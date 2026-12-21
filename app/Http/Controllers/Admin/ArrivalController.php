<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arrival;
use App\Models\Family;
use App\Models\Facility;
use App\Support\FacilityCapacity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ArrivalController extends Controller
{
    private function familiesFor($user)
    {
        return $user->role === 'admin'
            ? Family::query()
            : Family::where('user_id', $user->id);
    }

    private function arrivalsFor($user)
    {
        return $user->role === 'admin'
            ? Arrival::query()
            : Arrival::whereHas('family', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // تحميل آخر حركة مع الأسر باستعلام مجمّع بدلاً من استعلام لكل أسرة.
        $families = $this->familiesFor($user)->with('latestArrival')->orderBy('name')->get();
        foreach ($families as $family) {
            $latest = $family->latestArrival;

            $family->current_movement = $latest ? $latest->type : null;
            $family->current_state = $latest && $latest->type === 'وصول'
                ? 'داخل المركز'
                : ($latest && $latest->type === 'مغادرة' ? 'غادرت' : 'لم تصل');
        }

        $log = $this->arrivalsFor($user)
            ->with(['family', 'user'])
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.arrivals.arrivals', compact('log', 'families'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'family_id' => [
                'required',
                'integer',
                Rule::in($this->familiesFor($user)->pluck('id')->all()),
            ],
            'type' => ['required', Rule::in(['وصول', 'مغادرة'])],
            'occurred_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $message = null;

        DB::transaction(function () use ($validated, $user, &$message) {
            $family = $this->familiesFor($user)
                ->whereKey($validated['family_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $latest = Arrival::where('family_id', $family->id)
                ->orderByDesc('occurred_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            // The datetime-local input represents Gaza local time. Store timestamps in UTC.
            $occurredAt = Carbon::createFromFormat('Y-m-d\TH:i', $validated['occurred_at'], 'Asia/Gaza');

            // Do not allow recording a movement in the future (Gaza local time).
            if ($occurredAt->greaterThan(Carbon::now('Asia/Gaza'))) {
                $message = 'لا يمكن تسجيل حركة بتاريخ أو توقيت مستقبلي. اختر التاريخ والوقت الحاليين أو وقتًا سابقًا.';
                return;
            }

            $occurredAt->utc();

            if ($latest && $occurredAt->lessThanOrEqualTo($latest->occurred_at)) {
                $message = 'تاريخ ووقت الحركة يجب أن يكونا بعد آخر حركة مسجلة لهذه الأسرة.';
                return;
            }

            if ($validated['type'] === 'وصول' && $latest && $latest->type === 'وصول') {
                $message = 'هذه الأسرة مسجلة حاليًا داخل المركز، ولا يمكن تسجيل وصول جديد قبل تسجيل مغادرتها.';
                return;
            }

            if ($validated['type'] === 'مغادرة' && (!$latest || $latest->type !== 'وصول')) {
                $message = 'لا يمكن تسجيل مغادرة؛ هذه الأسرة ليست مسجلة حاليًا داخل المركز.';
                return;
            }

            if ($validated['type'] === 'وصول' && $family->facility_id) {
                $facility = Facility::whereKey($family->facility_id)->lockForUpdate()->first();
                if ($facility) {
                    $familyPeople = $family->individuals()->count();
                    if (!FacilityCapacity::canFit($facility, $familyPeople)) {
                        $occupied = FacilityCapacity::occupied($facility);
                        $remaining = max(0, (int) $facility->capacity - $occupied);
                        $message = "لا يمكن تسجيل الوصول؛ المرفق لا يتسع لجميع أفراد الأسرة. المتبقي حالياً: {$remaining} فرداً.";
                        return;
                    }
                }
            }

            $arrival = Arrival::create([
                'family_id' => $family->id,
                'user_id' => $user->id,
                'type' => $validated['type'],
                'occurred_at' => $occurredAt,
                'note' => $validated['note'] ?? null,
            ]);
            \App\Support\ActivityLogger::log($validated['type'] === 'وصول' ? 'تسجيل وصول' : 'تسجيل مغادرة', 'تم تسجيل ' . $validated['type'] . ' للأسرة «' . $family->name . '» (رب الأسرة: ' . $family->head_name . ').', $arrival, $user);

            $family->update([
                'status' => $validated['type'] === 'وصول' ? 'مقيمة' : 'غادرت',
            ]);
        });

        if ($message) {
            return redirect('/arrivals')->withInput()->withErrors(['family_id' => $message]);
        }

        return redirect('/arrivals')->with('success', 'تم تسجيل الحركة بنجاح.');
    }
}
