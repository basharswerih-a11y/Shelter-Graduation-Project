<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Arrival;
use App\Models\Family;
use App\Models\Facility;
use App\Models\Need;
use App\Support\FacilityCapacity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->role === 'admin';

        // المدير يرى بيانات المركز كاملة، ومسؤول المخيم يرى بيانات الأسر التي سجلها فقط.
        $familiesQuery = Family::query();
        if (!$isAdmin) {
            $familiesQuery->where('user_id', $user->id);
        }

        $familyIds = (clone $familiesQuery)->select('id');
        $familiesCount = (clone $familiesQuery)->count();
        $individualsCount = \App\Models\Individual::whereIn('family_id', $familyIds)->count();

        $residentFamiliesQuery = (clone $familiesQuery)->whereHas('latestArrival', function ($query) {
            $query->where('type', 'وصول');
        });
        $residentFamiliesCount = (clone $residentFamiliesQuery)->count();

        $needsQuery = Need::query()->whereIn('family_id', $familyIds);
        $pendingNeedsCount = (clone $needsQuery)->whereIn('status', ['جديد', 'قيد المعالجة'])->count();
        $urgentNeedsCount = (clone $needsQuery)->where('priority', 'عاجلة')->whereIn('status', ['جديد', 'قيد المعالجة'])->count();
        $completedNeedsCount = (clone $needsQuery)->where('status', 'مكتمل')->count();

        $todayStart = Carbon::now('Asia/Gaza')->startOfDay()->utc();
        $todayEnd = Carbon::now('Asia/Gaza')->endOfDay()->utc();
        $arrivalsQuery = Arrival::whereIn('family_id', $familyIds)->whereBetween('occurred_at', [$todayStart, $todayEnd]);
        $todayArrivalsCount = (clone $arrivalsQuery)->where('type', 'وصول')->count();
        $todayDeparturesCount = (clone $arrivalsQuery)->where('type', 'مغادرة')->count();

        $activitiesQuery = Activity::query();
        if (!$isAdmin) {
            $activitiesQuery->where('actor_user_id', $user->id);
        }
        $recentActivities = $activitiesQuery->orderByDesc('created_at')->orderByDesc('id')->limit(5)->get();

        $priorityNeeds = (clone $needsQuery)
            ->with('family')
            ->whereIn('status', ['جديد', 'قيد المعالجة'])
            ->orderByRaw("CASE priority WHEN 'عاجلة' THEN 1 WHEN 'متوسطة' THEN 2 WHEN 'عادية' THEN 3 ELSE 4 END")
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // حساب الإشغال من حركات الوصول الفعلية، وليس من أرقام ثابتة.
        $facilities = Facility::where('status', 'نشط')
            ->whereNotNull('capacity')
            ->where('capacity', '>', 0)
            ->get();
        $totalCapacity = (int) $facilities->sum('capacity');
        $occupiedPeople = 0;
        foreach ($facilities as $facility) {
            $occupiedPeople += FacilityCapacity::occupied($facility);
        }
        $hasCapacity = $totalCapacity > 0;
        $remainingCapacity = $hasCapacity ? max(0, $totalCapacity - $occupiedPeople) : null;
        $occupancyPercentage = $hasCapacity ? min(100, round(($occupiedPeople / $totalCapacity) * 100)) : 0;

        return view('admin.dashbord.dashboard', compact(
            'familiesCount', 'individualsCount', 'residentFamiliesCount',
            'pendingNeedsCount', 'urgentNeedsCount', 'completedNeedsCount',
            'todayArrivalsCount', 'todayDeparturesCount', 'recentActivities', 'priorityNeeds',
            'totalCapacity', 'occupiedPeople', 'remainingCapacity', 'occupancyPercentage', 'hasCapacity'
        ));
    }
}
