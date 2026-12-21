<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\FacilityCapacity;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::with(['families.latestArrival', 'families.individuals'])
            ->orderBy('name')
            ->get();

        foreach ($facilities as $facility) {
            $facility->occupied = FacilityCapacity::occupied($facility);
            $facility->display_status = FacilityCapacity::displayStatus($facility, $facility->occupied);
        }

        $isAdmin = auth()->user()->role === 'admin';

        return view('admin.facilities.facilities', compact('facilities', 'isAdmin'));
    }

    public function show(Request $request, $id)
    {
        $facility = Facility::findOrFail($id);

        // المدير يرى جميع الأسر المرتبطة بالمرفق، ومسؤول المخيم يرى الأسر التي سجلها فقط.
        $familiesQuery = $facility->families();
        if ($request->user()->role !== 'admin') {
            $familiesQuery->where('user_id', $request->user()->id);
        }

        $families = $familiesQuery
            ->with(['creator', 'individuals', 'latestArrival'])
            ->withCount('individuals')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($families as $family) {
            $family->display_status = $family->latestArrival
                ? ($family->latestArrival->type === 'مغادرة' ? 'غادرت' : 'مقيمة')
                : 'مقيمة';
        }

        $occupied = FacilityCapacity::occupied($facility);
        $remaining = $facility->capacity !== null
            ? max(0, (int) $facility->capacity - $occupied)
            : null;

        $isAdmin = $request->user()->role === 'admin';

        return view('admin.facilities.show', compact(
            'facility', 'families', 'occupied', 'remaining', 'isAdmin'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['سكن عائلي', 'سكن جماعي', 'خدمات'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'status' => ['required', Rule::in(['نشط', 'تحت الصيانة'])],
        ]);

        $facility = Facility::create($validated);
        \App\Support\ActivityLogger::log('إضافة مرفق', 'تمت إضافة المرفق «' . $facility->name . '» (' . $facility->type . ').', $facility, $request->user());

        return redirect('/facilities')->with('success', 'تمت إضافة المرفق بنجاح.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in(['سكن عائلي', 'سكن جماعي', 'خدمات'])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'status' => ['required', Rule::in(['نشط', 'تحت الصيانة'])],
        ]);

        $error = null;
        DB::transaction(function () use ($id, $validated, &$error) {
            $facility = Facility::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($validated['type'] === 'خدمات' && $facility->families()->exists()) {
                $error = ['type' => 'لا يمكن تحويل المرفق إلى خدمات ما دامت هناك أسر مرتبطة به. انقل الأسر أولاً.'];
                return;
            }

            $occupied = FacilityCapacity::occupied($facility);
            if ($validated['capacity'] !== null && (int) $validated['capacity'] < $occupied) {
                $error = ['capacity' => "لا يمكن تخفيض السعة إلى أقل من الإشغال الحالي ({$occupied} فرداً)."];
                return;
            }

            $oldValues = $facility->only(['name', 'address', 'type', 'capacity', 'status']);
            $facility->update($validated);
            if ($oldValues != $facility->only(['name', 'address', 'type', 'capacity', 'status'])) {
                \App\Support\ActivityLogger::log('تعديل مرفق', 'تم تحديث بيانات المرفق «' . $facility->name . '».', $facility, auth()->user());
            }
        });

        if ($error) {
            return back()->withErrors($error)->withInput();
        }

        return redirect('/facilities')->with('success', 'تم تحديث بيانات المرفق بنجاح.');
    }

    public function destroy($id)
    {
        $facility = Facility::findOrFail($id);
        $facilityName = $facility->name;
        $facility->delete(); // تبقى الأسر محفوظة ويصبح المرفق غير محدد لها.
        \App\Support\ActivityLogger::log('حذف مرفق', 'تم حذف المرفق «' . $facilityName . '».', $facility, request()->user());

        return redirect('/facilities')->with('success', 'تم حذف المرفق، ولم تُحذف الأسر المرتبطة به.');
    }
}
