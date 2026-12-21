<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Arrival;
use App\Models\Facility;
use App\Models\Family;
use App\Models\Individual;
use App\Models\Need;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        $validated = $request->validate([
            'period' => ['nullable', 'in:all,today,week,month,custom'],
            'date_from' => ['required_if:period,custom', 'nullable', 'date'],
            'date_to' => ['required_if:period,custom', 'nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $period = $validated['period'] ?? 'month';
        $today = Carbon::now('Asia/Gaza')->startOfDay();
        $from = null;
        $to = null;

        if ($period === 'today') {
            $from = $today->copy();
            $to = $today->copy()->endOfDay();
        } elseif ($period === 'week') {
            $from = $today->copy()->startOfWeek();
            $to = $today->copy()->endOfDay();
        } elseif ($period === 'month') {
            $from = $today->copy()->startOfMonth();
            $to = $today->copy()->endOfDay();
        } elseif ($period === 'custom') {
            $from = !empty($validated['date_from'])
                ? Carbon::parse($validated['date_from'], 'Asia/Gaza')->startOfDay()
                : null;
            $to = !empty($validated['date_to'])
                ? Carbon::parse($validated['date_to'], 'Asia/Gaza')->endOfDay()
                : null;
        }

        // تخزين التواريخ في قاعدة البيانات يتم وفق UTC، بينما يختار المستخدم التواريخ بتوقيت غزة.
        $fromUtc = $from ? $from->copy()->utc() : null;
        $toUtc = $to ? $to->copy()->utc() : null;
        $applyRange = function ($query, $column) use ($fromUtc, $toUtc) {
            if ($fromUtc) {
                $query->where($column, '>=', $fromUtc);
            }
            if ($toUtc) {
                $query->where($column, '<=', $toUtc);
            }
            return $query;
        };

        $familiesQuery = Family::query();
        if (!$isAdmin) {
            $familiesQuery->where('user_id', $user->id);
        }

        $allFamilies = (clone $familiesQuery)
            ->with('latestArrival')
            ->withCount('individuals')
            ->get();

        $insideFamilies = $allFamilies->filter(function ($family) {
            return $family->latestArrival && $family->latestArrival->type === 'وصول';
        });
        $departedFamilies = $allFamilies->filter(function ($family) {
            return $family->latestArrival && $family->latestArrival->type === 'مغادرة';
        });
        $notArrivedFamilies = $allFamilies->filter(function ($family) {
            return !$family->latestArrival;
        });

        $familyCountInPeriod = $applyRange((clone $familiesQuery), 'created_at')->count();
        $totalFamilies = $allFamilies->count();
        $totalIndividuals = (int) $allFamilies->sum('individuals_count');
        $insideIndividuals = (int) $insideFamilies->sum('individuals_count');

        $individualsQuery = Individual::query()->whereHas('family', function ($query) use ($user, $isAdmin) {
            if (!$isAdmin) {
                $query->where('user_id', $user->id);
            }
        });
        $individuals = $individualsQuery->get(['age', 'gender']);
        $genderCounts = [
            'ذكر' => $individuals->where('gender', 'ذكر')->count(),
            'أنثى' => $individuals->where('gender', 'أنثى')->count(),
        ];
        $ageCounts = [
            'أقل من 18 سنة' => $individuals->filter(function ($person) { return $person->age !== null && $person->age < 18; })->count(),
            '18 إلى 59 سنة' => $individuals->filter(function ($person) { return $person->age !== null && $person->age >= 18 && $person->age < 60; })->count(),
            '60 سنة فأكثر' => $individuals->filter(function ($person) { return $person->age !== null && $person->age >= 60; })->count(),
            'العمر غير محدد' => $individuals->whereNull('age')->count(),
        ];

        $arrivalsQuery = Arrival::query();
        if (!$isAdmin) {
            $arrivalsQuery->whereHas('family', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }
        $arrivalsInPeriod = $applyRange((clone $arrivalsQuery), 'occurred_at')
            ->with(['family:id,name,head_name', 'user:id,name'])
            ->orderByDesc('occurred_at')
            ->get();
        $arrivalCounts = [
            'وصول' => $arrivalsInPeriod->where('type', 'وصول')->count(),
            'مغادرة' => $arrivalsInPeriod->where('type', 'مغادرة')->count(),
        ];

        $needsQuery = Need::query()->whereHas('family', function ($query) use ($user, $isAdmin) {
            if (!$isAdmin) {
                $query->where('user_id', $user->id);
            }
        });
        $needsInPeriod = $applyRange((clone $needsQuery), 'created_at')->with(['family:id,name,head_name', 'creator:id,name'])->get();
        $needStatusCounts = [
            'جديد' => $needsInPeriod->where('status', 'جديد')->count(),
            'قيد المعالجة' => $needsInPeriod->where('status', 'قيد المعالجة')->count(),
            'مكتمل' => $needsInPeriod->where('status', 'مكتمل')->count(),
            'مرفوض' => $needsInPeriod->where('status', 'مرفوض')->count(),
        ];
        $needPriorityCounts = [
            'عاجلة' => $needsInPeriod->where('priority', 'عاجلة')->count(),
            'متوسطة' => $needsInPeriod->where('priority', 'متوسطة')->count(),
            'عادية' => $needsInPeriod->where('priority', 'عادية')->count(),
        ];
        $needTypeCounts = $needsInPeriod->groupBy('type')->map->count()->sortDesc()->take(6);

        // المرافق تظهر للموظف فقط إذا كانت مرتبطة بأسرة من الأسر التابعة له.
        $facilitiesQuery = Facility::query()->with(['families' => function ($query) use ($user, $isAdmin) {
            if (!$isAdmin) {
                $query->where('user_id', $user->id);
            }
            $query->with('latestArrival')->withCount('individuals');
        }]);
        if (!$isAdmin) {
            $facilitiesQuery->whereHas('families', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }
        $facilities = $facilitiesQuery->orderBy('name')->get()->map(function ($facility) {
            $occupied = (int) $facility->families->filter(function ($family) {
                return $family->latestArrival && $family->latestArrival->type === 'وصول';
            })->sum('individuals_count');
            $facility->report_occupied = $occupied;
            $facility->report_families = $facility->families->count();
            $facility->report_remaining = $facility->capacity !== null
                ? max(0, (int) $facility->capacity - $occupied)
                : null;
            $facility->report_occupancy_percent = $facility->capacity
                ? min(100, round(($occupied / (int) $facility->capacity) * 100))
                : null;
            return $facility;
        });

        $employeePerformance = collect();
        if ($isAdmin) {
            $employeePerformance = User::where('role', 'reception')->orderBy('name')->get()->map(function ($employee) use ($applyRange) {
                $employeeFamilies = $applyRange(
                    Family::where('user_id', $employee->id), 'created_at'
                )->withCount('individuals')->get();
                $employee->report_families = $employeeFamilies->count();
                $employee->report_individuals = (int) $employeeFamilies->sum('individuals_count');
                $employee->report_needs = $applyRange(
                    Need::where('user_id', $employee->id), 'created_at'
                )->count();
                $employee->report_arrivals = $applyRange(
                    Arrival::where('user_id', $employee->id)->where('type', 'وصول'), 'occurred_at'
                )->count();
                $employee->report_departures = $applyRange(
                    Arrival::where('user_id', $employee->id)->where('type', 'مغادرة'), 'occurred_at'
                )->count();
                return $employee;
            });
        }

        // تجميع حركات الوصول والمغادرة حسب اليوم للفترات القصيرة، وحسب الشهر للفترات الأطول.
        $trendRows = (clone $arrivalsQuery)->when($fromUtc, function ($query) use ($fromUtc) {
            $query->where('occurred_at', '>=', $fromUtc);
        })->when($toUtc, function ($query) use ($toUtc) {
            $query->where('occurred_at', '<=', $toUtc);
        })->get(['type', 'occurred_at']);

        $trendStart = $from ? $from->copy()->startOfDay() : ($trendRows->isNotEmpty()
            ? Carbon::parse($trendRows->min('occurred_at'))->timezone('Asia/Gaza')->startOfMonth()
            : $today->copy()->startOfMonth());
        $trendEnd = $to ? $to->copy()->startOfDay() : $today->copy();
        $dailyTrend = $trendStart->diffInDays($trendEnd) <= 45;
        if (!$dailyTrend) {
            $trendStart->startOfMonth();
            $trendEnd->startOfMonth();
        }
        $labels = [];
        $arrivalTrend = [];
        $departureTrend = [];
        $bucketCounts = [];
        foreach ($trendRows as $movement) {
            $date = Carbon::parse($movement->occurred_at)->timezone('Asia/Gaza');
            $key = $dailyTrend ? $date->format('Y-m-d') : $date->format('Y-m');
            if (!isset($bucketCounts[$key])) {
                $bucketCounts[$key] = ['وصول' => 0, 'مغادرة' => 0];
            }
            if (isset($bucketCounts[$key][$movement->type])) {
                $bucketCounts[$key][$movement->type]++;
            }
        }
        $step = $dailyTrend ? '1 day' : '1 month';
        foreach (CarbonPeriod::create($trendStart, $step, $trendEnd) as $date) {
            $key = $dailyTrend ? $date->format('Y-m-d') : $date->format('Y-m');
            $labels[] = $dailyTrend ? $date->format('d/m') : $date->format('m/Y');
            $arrivalTrend[] = $bucketCounts[$key]['وصول'] ?? 0;
            $departureTrend[] = $bucketCounts[$key]['مغادرة'] ?? 0;
        }

        $periodLabel = $period === 'all'
            ? 'جميع الفترات'
            : ($from && $to ? $from->format('Y-m-d') . ' إلى ' . $to->format('Y-m-d') : 'الفترة المحددة');

        return view('admin.reports.reports', compact(
            'isAdmin', 'period', 'from', 'to', 'periodLabel',
            'totalFamilies', 'familyCountInPeriod', 'totalIndividuals', 'insideIndividuals',
            'insideFamilies', 'departedFamilies', 'notArrivedFamilies',
            'genderCounts', 'ageCounts', 'arrivalCounts', 'arrivalsInPeriod',
            'needsInPeriod', 'needStatusCounts', 'needPriorityCounts', 'needTypeCounts',
            'facilities', 'employeePerformance', 'labels', 'arrivalTrend', 'departureTrend'
        ));
    }
}
