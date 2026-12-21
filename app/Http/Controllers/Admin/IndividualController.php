<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Individual;
use App\Models\Facility;
use App\Support\FacilityCapacity;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IndividualController extends Controller
{
    private function familiesFor($user)
    {
        return $user->role === 'admin' ? Family::query() : Family::where('user_id', $user->id);
    }

    private function individualsFor($user)
    {
        return $user->role === 'admin'
            ? Individual::query()
            : Individual::whereHas('family', function ($query) use ($user) { $query->where('user_id', $user->id); });
    }

    public function index(Request $request)
    {
        $individuals = $this->individualsFor($request->user())
            ->with(['family.creator:id,name'])
            ->orderBy('individuals.id')
            ->get();

        // رقم عرض مستقل للأفراد الذين سجلهم كل موظف.
        $individualCounters = [];
        foreach ($individuals as $person) {
            $ownerKey = optional($person->family)->user_id ?: 'unassigned';
            $individualCounters[$ownerKey] = ($individualCounters[$ownerKey] ?? 0) + 1;
            $person->display_number = $individualCounters[$ownerKey];
        }

        $families = $this->familiesFor($request->user())->orderBy('name')->get();
        return view('admin.families.individuals', compact('individuals', 'families'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'family_id' => ['required', 'integer', Rule::in($this->familiesFor($request->user())->pluck('id')->all())],
            'age' => ['required', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', Rule::in(['ذكر', 'أنثى'])],
        ]);
        $error = null;
        DB::transaction(function () use ($validated, &$error) {
            $family = Family::whereKey($validated['family_id'])->lockForUpdate()->firstOrFail();
            if ($family->facility_id && FacilityCapacity::familyIsInside($family)) {
                $facility = Facility::whereKey($family->facility_id)->lockForUpdate()->first();
                if ($facility && !FacilityCapacity::canFit($facility, 1)) {
                    $error = 'إضافة هذا الفرد ستؤدي إلى تجاوز سعة المرفق السكني.';
                    return;
                }
            }
            $person = Individual::create($validated);
            \App\Support\ActivityLogger::log('إضافة فرد', 'تمت إضافة الفرد «' . $person->name . '» إلى الأسرة رقم ' . $family->id . '.', $person, auth()->user());
        });
        if ($error) {
            return back()->withInput()->withErrors(['family_id' => $error]);
        }
        return redirect('/individuals')->with('success', 'تمت إضافة الفرد وربطه بالأسرة بنجاح.');
    }

    public function destroy(Request $request, $id)
    {
        $individual = $this->individualsFor($request->user())->findOrFail($id);
        $familyId = $individual->family_id;
        $personName = $individual->name;
        $individual->delete();
        \App\Support\ActivityLogger::log('حذف فرد', 'تم حذف الفرد «' . $personName . '» من الأسرة رقم ' . $familyId . '.', $individual, $request->user());

        return redirect('/individuals')->with('success', 'تم حذف الفرد بنجاح.');
    }

    public function update(Request $request, $id)
    {
        $individual = $this->individualsFor($request->user())->findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'family_id' => ['required', 'integer', Rule::in($this->familiesFor($request->user())->pluck('id')->all())],
            'age' => ['required', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', Rule::in(['ذكر', 'أنثى'])],
        ]);
        $error = null;
        DB::transaction(function () use ($individual, $validated, &$error) {
            $targetFamily = Family::whereKey($validated['family_id'])->lockForUpdate()->firstOrFail();
            $sourceFamily = Family::whereKey($individual->family_id)->first();
            $sameFamily = (int) $individual->family_id === (int) $targetFamily->id;
            $sourceAlreadyCountsInTargetFacility = !$sameFamily
                && $sourceFamily
                && $sourceFamily->facility_id
                && (int) $sourceFamily->facility_id === (int) $targetFamily->facility_id
                && FacilityCapacity::familyIsInside($sourceFamily);

            if (!$sameFamily && !$sourceAlreadyCountsInTargetFacility && $targetFamily->facility_id && FacilityCapacity::familyIsInside($targetFamily)) {
                $facility = Facility::whereKey($targetFamily->facility_id)->lockForUpdate()->first();
                if ($facility && !FacilityCapacity::canFit($facility, 1)) {
                    $error = 'نقل هذا الفرد سيؤدي إلى تجاوز سعة المرفق السكني للأسرة الجديدة.';
                    return;
                }
            }
            $oldName = $individual->name;
            $oldFamilyId = $individual->family_id;
            $individual->update($validated);
            if ($oldName !== $individual->name || (int) $oldFamilyId !== (int) $individual->family_id) {
                \App\Support\ActivityLogger::log('تعديل فرد', 'تم تعديل بيانات الفرد «' . $individual->name . '»' . ($oldFamilyId != $individual->family_id ? ' ونقله من الأسرة رقم ' . $oldFamilyId . ' إلى الأسرة رقم ' . $individual->family_id : '') . '.', $individual, auth()->user());
            }
        });
        if ($error) {
            return back()->withInput()->withErrors(['family_id' => $error]);
        }
        return redirect('/individuals')->with('success', 'تم تحديث بيانات الفرد بنجاح.');
    }
}
