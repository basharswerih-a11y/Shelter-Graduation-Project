<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $user = $request->user();

        // المدير يرى سجل النظام كاملاً، ومسؤول المخيم يرى عملياته فقط.
        $baseQuery = Activity::query();
        if ($user->role !== 'admin') {
            $baseQuery->where('actor_user_id', $user->id);
        }

        $todayStart = Carbon::now('Asia/Gaza')->startOfDay()->utc();
        $todayEnd = Carbon::now('Asia/Gaza')->endOfDay()->utc();
        $todayCount = (clone $baseQuery)->whereBetween('created_at', [$todayStart, $todayEnd])->count();
        $totalCount = (clone $baseQuery)->count();
        $activeUsersCount = (clone $baseQuery)->whereNotNull('actor_user_id')->distinct('actor_user_id')->count('actor_user_id');

        $types = (clone $baseQuery)
            ->select('activity_type')
            ->distinct()
            ->orderBy('activity_type')
            ->pluck('activity_type');

        $query = (clone $baseQuery)->with('actor');

        if ($request->filled('type')) {
            $query->where('activity_type', $request->input('type'));
        }

        if ($request->filled('date')) {
            $selectedDate = Carbon::createFromFormat('Y-m-d', $validated['date'], 'Asia/Gaza');
            $query->whereBetween('created_at', [$selectedDate->copy()->startOfDay()->utc(), $selectedDate->copy()->endOfDay()->utc()]);
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('description', 'like', '%' . $search . '%')
                    ->orWhere('activity_type', 'like', '%' . $search . '%')
                    ->orWhere('actor_name', 'like', '%' . $search . '%')
                    ->orWhereHas('actor', function ($actorQuery) use ($search) {
                        $actorQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $activities = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.activity.activity', compact(
            'activities',
            'types',
            'todayCount',
            'totalCount',
            'activeUsersCount'
        ));
    }
}
