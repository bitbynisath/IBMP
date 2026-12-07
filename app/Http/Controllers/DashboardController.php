<?php

namespace App\Http\Controllers;

use App\Models\MyTask;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();
        $todayIndex = $now->dayOfWeekIso - 1; // 0 = Monday … 6 = Sunday

        // Completed per day this week: one grouped query.
        $completedByDay = MyTask::query()
            ->where('status', 'completed')
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->selectRaw('DATE(completed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $weekDays = [];
        $weekCompleted = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $weekDays[] = $date;
            $weekCompleted[] = $i > $todayIndex
                ? null
                : (int) ($completedByDay[$date->toDateString()] ?? 0);
        }

        // Created this week, grouped by current status: one query.
        $createdByStatus = MyTask::query()
            ->where('created_at', '>=', $weekStart)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dashboard', [
            'totalTasks' => MyTask::count(),
            'pendingTasks' => MyTask::where('status', 'pending')->count(),
            'inProgressTasks' => MyTask::where('status', 'in_progress')->count(),
            'completedTasks' => MyTask::where('status', 'completed')->count(),
            'recentTasks' => MyTask::with('user')->latest()->take(5)->get(),

            'weekDays' => $weekDays,
            'weekCompleted' => $weekCompleted,
            'todayIndex' => $todayIndex,
            'createdThisWeek' => (int) $createdByStatus->sum(),
            'pendingNewThisWeek' => (int) ($createdByStatus['pending'] ?? 0),
            'inProgressNewThisWeek' => (int) ($createdByStatus['in_progress'] ?? 0),
            'completedThisWeek' => array_sum(array_filter($weekCompleted, fn ($v) => $v !== null)),
        ]);
    }
}
