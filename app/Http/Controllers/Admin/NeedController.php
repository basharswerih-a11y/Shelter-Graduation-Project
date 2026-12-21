<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Need;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class NeedController extends Controller
{
    private function familiesFor($user)
    {
        return $user->role === 'admin'
            ? Family::query()
            : Family::where('user_id', $user->id);
    }

    private function needsFor($user)
    {
        return $user->role === 'admin'
            ? Need::query()
            : Need::whereHas('family', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $families = $this->familiesFor($user)
            ->orderBy('name')
            ->get();

        $needs = $this->needsFor($user)
            ->with(['family', 'creator', 'histories.user'])
            ->orderByRaw("CASE priority WHEN 'عاجلة' THEN 1 WHEN 'متوسطة' THEN 2 WHEN 'عادية' THEN 3 ELSE 4 END")
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        // إنشاء رقم عرض مستقل لكل موظف حسب تسلسل تسجيله للاحتياجات.
        // يبقى الرقم ثابتاً حتى لو تغيّر ترتيب العرض حسب الأولوية.
        $needs->groupBy('user_id')->each(function ($employeeNeeds) {
            $employeeNeeds->sortBy('id')->values()->each(function ($need, $index) {
                $need->display_number = $index + 1;
            });
        });

        // تجميع احتياجات المدير حسب الموظف الذي سجّل كل طلب.
        // بالنسبة لمسؤول المخيم ستحتوي المجموعة على بياناته فقط.
        $needGroups = $needs->groupBy(function ($need) {
            return $need->user_id ?: 'unassigned';
        })->sortBy(function ($groupNeeds) {
            return optional($groupNeeds->first()->creator)->name ?? 'بيانات غير منسوبة لموظف';
        }, SORT_NATURAL | SORT_FLAG_CASE);

        return view('admin.needs.needs', compact('needs', 'families', 'needGroups'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:150'],
            'priority' => ['required', Rule::in(['عاجلة', 'متوسطة', 'عادية'])],
        ], [
            'type.required' => 'نوع الاحتياج مطلوب.',
            'type.max' => 'نوع الاحتياج يجب ألا يتجاوز 150 حرفاً.',
            'priority.required' => 'يرجى تحديد أولوية الاحتياج.',
            'priority.in' => 'الأولوية المختارة غير صحيحة.',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($id, $user, $validated) {
            $need = $this->needsFor($user)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldType = $need->type;
            $oldPriority = $need->priority;
            $newType = trim($validated['type']);
            $newPriority = $validated['priority'];

            if ($oldType === $newType && $oldPriority === $newPriority) {
                return;
            }

            $need->update([
                'type' => $newType,
                'priority' => $newPriority,
            ]);
            \App\Support\ActivityLogger::log('تعديل احتياج', 'تم تعديل احتياج «' . $newType . '» للأسرة رقم ' . $need->family_id . '.', $need, $user);

            $changes = [];
            if ($oldType !== $newType) {
                $changes[] = 'نوع الاحتياج: من "' . $oldType . '" إلى "' . $newType . '"';
            }
            if ($oldPriority !== $newPriority) {
                $changes[] = 'الأولوية: من "' . $oldPriority . '" إلى "' . $newPriority . '"';
            }

            // حفظ تعديل البيانات في سجل المتابعة دون تغيير حالة الطلب.
            $need->histories()->create([
                'user_id' => $user->id,
                'old_status' => null,
                'new_status' => $need->status,
                'note' => 'تعديل بيانات الاحتياج: ' . implode('؛ ', $changes),
            ]);
        });

        return redirect('/needs')->with('success', 'تم حفظ تعديلات الاحتياج بنجاح.');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $familyIds = $this->familiesFor($user)->pluck('id')->all();

        $validated = $request->validate([
            'family_id' => ['required', 'integer', Rule::in($familyIds)],
            'type' => ['required', 'string', 'max:150'],
            'priority' => ['required', Rule::in(['عاجلة', 'متوسطة', 'عادية'])],
        ], [
            'family_id.required' => 'يرجى اختيار الأسرة.',
            'family_id.in' => 'الأسرة المختارة غير متاحة لحسابك.',
            'type.required' => 'نوع الاحتياج مطلوب.',
            'priority.required' => 'يرجى تحديد أولوية الاحتياج.',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $need = Need::create([
                'family_id' => $validated['family_id'],
                'user_id' => $user->id,
                'type' => trim($validated['type']),
                'priority' => $validated['priority'],
                'status' => 'جديد',
            ]);

            $need->histories()->create([
                'user_id' => $user->id,
                'old_status' => null,
                'new_status' => 'جديد',
                'note' => 'تم تسجيل الاحتياج.',
            ]);
            \App\Support\ActivityLogger::log('إضافة احتياج', 'تم تسجيل احتياج «' . $need->type . '» بأولوية «' . $need->priority . '» للأسرة رقم ' . $need->family_id . '.', $need, $user);
        });

        return redirect('/needs')->with('success', 'تم تسجيل الاحتياج بنجاح.');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['جديد', 'قيد المعالجة', 'مكتمل', 'مرفوض'])],
            'rejection_reason' => ['required_if:status,مرفوض', 'nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'يرجى اختيار الحالة الجديدة.',
            'status.in' => 'الحالة المختارة غير صحيحة.',
            'rejection_reason.required_if' => 'سبب الرفض إلزامي عند اختيار حالة مرفوض.',
            'rejection_reason.max' => 'سبب الرفض يجب ألا يتجاوز 2000 حرف.',
        ]);

        $user = $request->user();
        $message = null;

        DB::transaction(function () use ($id, $user, $validated, &$message) {
            $need = $this->needsFor($user)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $need->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                $message = 'الاحتياج مسجل بهذه الحالة بالفعل؛ اختر حالة مختلفة.';
                return;
            }

            $reason = $newStatus === 'مرفوض'
                ? trim($validated['rejection_reason'])
                : null;

            $need->update([
                'status' => $newStatus,
                'rejection_reason' => $reason,
            ]);

            $need->histories()->create([
                'user_id' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $reason,
            ]);
            \App\Support\ActivityLogger::log('تغيير حالة احتياج', 'تم تغيير حالة احتياج «' . $need->type . '» من «' . $oldStatus . '» إلى «' . $newStatus . '» للأسرة رقم ' . $need->family_id . '.', $need, $user);
        });

        if ($message) {
            return redirect('/needs')->withInput()->withErrors(['status' => $message]);
        }

        return redirect('/needs')->with('success', 'تم تحديث حالة الاحتياج وحفظها في سجل المتابعة.');
    }
}
