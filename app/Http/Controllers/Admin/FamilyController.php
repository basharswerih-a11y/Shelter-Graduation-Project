<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Facility;
use App\Support\FacilityCapacity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FamilyController extends Controller
{
    private function familiesFor($user)
    {
        return $user->role === 'admin' ? Family::query() : Family::where('user_id', $user->id);
    }

    public function index(Request $request)
    {
        $families = $this->familiesFor($request->user())
            ->leftJoin('users as family_creators', 'family_creators.id', '=', 'families.user_id')
            ->select('families.*', 'family_creators.name as creator_name')
            ->withCount('individuals')
            ->with(['latestArrival', 'facility'])
            ->orderByRaw('CASE WHEN family_creators.name IS NULL THEN 1 ELSE 0 END')
            ->orderBy('family_creators.name')
            ->orderBy('families.id')
            ->get();

        // حالة الأسرة مصدرها آخر حركة مسجلة؛ وعند عدم وجود حركات تبقى مقيمة.
        foreach ($families as $family) {
            $family->status = $family->latestArrival
                ? ($family->latestArrival->type === 'مغادرة' ? 'غادرت' : 'مقيمة')
                : 'مقيمة';
        }

        // رقم عرض مستقل لكل موظف، دون تغيير المعرّف الداخلي المستخدم في العلاقات.
        $familyCounters = [];
        foreach ($families as $family) {
            $ownerKey = $family->user_id ?: 'unassigned';
            $familyCounters[$ownerKey] = ($familyCounters[$ownerKey] ?? 0) + 1;
            $family->display_number = $familyCounters[$ownerKey];
        }

        $familyGroups = $families->groupBy(function ($family) {
            return $family->user_id ?: 'unassigned';
        });

        $facilities = Facility::whereIn('type', ['سكن عائلي', 'سكن جماعي'])->orderBy('name')->get();

        return view('admin.families.families', compact('families', 'familyGroups', 'facilities'));
    }

    public function store(Request $request)
    {
        $request->merge(['_form' => 'add_family']);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'head_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'regex:/^[0-9]{9}$/', 'unique:families,national_id'],
            'phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
        ], [
            'national_id.required' => 'رقم الهوية مطلوب.',
            'national_id.regex' => 'يجب أن يتكون رقم الهوية من 9 أرقام بالضبط.',
            'national_id.unique' => 'رقم الهوية مسجل مسبقاً. عدّل رقم الهوية ثم احفظ الأسرة مرة أخرى.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'يجب أن يتكون رقم الهاتف من 10 أرقام بالضبط.',
            'address.required' => 'عنوان الأسرة مطلوب.',
        ]);
        if (!empty($validated['facility_id'])) {
            $facility = Facility::whereKey($validated['facility_id'])->whereIn('type', ['سكن عائلي', 'سكن جماعي'])->first();
            if (!$facility || $facility->status !== 'نشط') {
                return back()->withErrors(['facility_id' => 'اختر مرفقاً سكنياً نشطاً.'])->withInput();
            }
            if ($facility->capacity !== null && (int) $facility->capacity > 0 && FacilityCapacity::occupied($facility) >= (int) $facility->capacity) {
                return back()->withErrors(['facility_id' => 'المرفق ممتلئ حالياً ولا يمكن إسناد أسرة جديدة إليه.'])->withInput();
            }
        }

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'مقيمة';
        $family = Family::create($validated);
        \App\Support\ActivityLogger::log('إضافة أسرة', 'تم تسجيل الأسرة «' . $family->name . '» وربطها برب الأسرة «' . $family->head_name . '».', $family, $request->user());
        return redirect('/families')->with('success', 'تم تسجيل الأسرة بنجاح.');
    }

    public function destroy(Request $request, $id)
    {
        $family = $this->familiesFor($request->user())->findOrFail($id);
        $familyName = $family->name;
        $headName = $family->head_name;
        $family->delete(); // حذف الأسرة يحذف أفرادها المرتبطين بها تلقائيًا وفق قيد قاعدة البيانات.
        \App\Support\ActivityLogger::log('حذف أسرة', 'تم حذف الأسرة «' . $familyName . '» ورب الأسرة «' . $headName . '» مع أفرادها المرتبطين.', $family, $request->user());

        return redirect('/families')->with('success', 'تم حذف الأسرة وأفرادها المرتبطين بها بنجاح.');
    }

    public function update(Request $request, $id)
    {
        $family = $this->familiesFor($request->user())->findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'head_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'regex:/^[0-9]{9}$/', Rule::unique('families', 'national_id')->ignore($family->id)],
            'phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
        ], [
            'national_id.regex' => 'يجب أن يتكون رقم الهوية من 9 أرقام بالضبط.',
            'national_id.unique' => 'رقم الهوية مسجل مسبقاً. يرجى إدخال رقم آخر.',
            'phone.regex' => 'يجب أن يتكون رقم الهاتف من 10 أرقام بالضبط.',
        ]);
        if (!empty($validated['facility_id'])) {
            $facility = Facility::whereKey($validated['facility_id'])->whereIn('type', ['سكن عائلي', 'سكن جماعي'])->first();
            $isCurrentFacility = $family->facility_id == $validated['facility_id'];
            if (!$facility || ($facility->status !== 'نشط' && !$isCurrentFacility)) {
                return back()->withErrors(['facility_id' => 'اختر مرفقاً سكنياً نشطاً.'])->withInput();
            }
            if (!$isCurrentFacility) {
                $people = FacilityCapacity::familyIsInside($family) ? $family->individuals()->count() : 0;
                if (!FacilityCapacity::canFit($facility, $people === 0 ? 1 : $people)) {
                    return back()->withErrors(['facility_id' => 'لا يمكن إسناد الأسرة؛ لا توجد سعة متاحة كافية في المرفق.'])->withInput();
                }
            }
        }

        $changes = [];
        foreach (['name' => 'اسم الأسرة', 'head_name' => 'رب الأسرة', 'national_id' => 'رقم الهوية', 'phone' => 'الهاتف', 'address' => 'العنوان', 'facility_id' => 'المرفق'] as $field => $label) {
            if (array_key_exists($field, $validated) && (string) ($family->{$field} ?? '') !== (string) ($validated[$field] ?? '')) { $changes[] = $label; }
        }
        $family->update($validated);
        if ($changes) { \App\Support\ActivityLogger::log('تعديل أسرة', 'تم تعديل بيانات الأسرة «' . $family->name . '»: ' . implode('، ', $changes) . '.', $family, $request->user()); }
        return redirect('/families')->with('success', 'تم تحديث بيانات الأسرة بنجاح.');
    }
}
