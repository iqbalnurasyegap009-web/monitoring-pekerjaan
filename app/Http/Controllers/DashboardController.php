<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\RoutineTask;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::today();

        // =========================
        // ADMIN: filter tunggal (karyawan)
        // =========================
        $selectedUserId = null;

        if ($user->isAdmin() && $request->filled('user')) {
            $selectedUserId = (int) $request->user;
        }

        /*
        |--------------------------------------------------------------------------
        | TASK TAMBAHAN (BASE QUERY)
        |--------------------------------------------------------------------------
        */
        $taskBase = Task::query()->with('user');

        if ($user->isKaryawan()) {
            $taskBase->where('assigned_to', $user->id);
        }

        // Admin filter by karyawan (sekali filter untuk semuanya)
        if ($user->isAdmin() && $selectedUserId) {
            $taskBase->where('assigned_to', $selectedUserId);
        }

        $tasks = (clone $taskBase)->latest()->get();

        /*
        |--------------------------------------------------------------------------
        | SUMMARY (mengikuti filter di atas)
        |--------------------------------------------------------------------------
        */
        $totalTasks    = (clone $taskBase)->count();
        $doneTasks     = (clone $taskBase)->where('status', 'done')->count();
        $progressTasks = (clone $taskBase)->where('status', 'progress')->count();

        /*
        |--------------------------------------------------------------------------
        | WIDGET: OVERDUE + UPCOMING (mengikuti filter)
        |--------------------------------------------------------------------------
        */
        $overdueBase = (clone $taskBase)
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<', $today);

        $overdueCount = (clone $overdueBase)->count();
        $overdueTasks = (clone $overdueBase)->orderBy('deadline')->limit(5)->get();

        $upcomingTasks = (clone $taskBase)
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->whereDate('deadline', '>=', $today)
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TASK RUTIN (mengikuti filter tunggal)
        |--------------------------------------------------------------------------
        */
        $routineBase = RoutineTask::with(['user', 'todayCheck'])
            ->where('is_active', true);

        if ($user->isKaryawan()) {
            $routineBase->where('user_id', $user->id);
        }

        if ($user->isAdmin() && $selectedUserId) {
            $routineBase->where('user_id', $selectedUserId);
        }

        $routineTasks = (clone $routineBase)->orderBy('user_id')->get();

        /*
        |--------------------------------------------------------------------------
        | SNAPSHOT PER KARYAWAN (ADMIN ONLY) - gabung tambahan+rutin
        |--------------------------------------------------------------------------
        */
        $staffSnapshots = collect();

        if ($user->isAdmin()) {
            $staffQuery = User::where('role', 'karyawan')->orderBy('name');

            if ($selectedUserId) {
                $staffQuery->where('id', $selectedUserId);
            }

            $staff = $staffQuery->get();
            $staffIds = $staff->pluck('id')->all();

            // === Agregat task tambahan per karyawan ===
            $taskAgg = Task::query()
                ->selectRaw('assigned_to,
                    COUNT(*) as total_tasks,
                    SUM(CASE WHEN status = "done" THEN 1 ELSE 0 END) as done_tasks,
                    SUM(CASE WHEN status = "progress" THEN 1 ELSE 0 END) as progress_tasks
                ')
                ->whereIn('assigned_to', $staffIds)
                ->groupBy('assigned_to')
                ->get()
                ->keyBy('assigned_to');

            // === Agregat task rutin (aktif) + checked today per karyawan ===
            // (aman tanpa join: pakai todayCheck relation yang sudah ada)
            $routineGrouped = RoutineTask::with('todayCheck')
                ->where('is_active', true)
                ->whereIn('user_id', $staffIds)
                ->get()
                ->groupBy('user_id');

            $staffSnapshots = $staff->map(function ($u) use ($taskAgg, $routineGrouped) {
                $t = $taskAgg->get($u->id);

                $routineList = $routineGrouped->get($u->id, collect());
                $routineTotal = $routineList->count();
                $routineChecked = $routineList->filter(fn ($rt) => (bool) ($rt->todayCheck ?? null))->count();

                return (object) [
                    'id'               => $u->id,
                    'name'             => $u->name,

                    // Task tambahan
                    'total_tasks'       => (int) ($t->total_tasks ?? 0),
                    'done_tasks'        => (int) ($t->done_tasks ?? 0),
                    'progress_tasks'    => (int) ($t->progress_tasks ?? 0),

                    // Task rutin (hari ini)
                    'routine_total'     => (int) $routineTotal,
                    'routine_checked'   => (int) $routineChecked,
                    'routine_unchecked' => (int) max(0, $routineTotal - $routineChecked),
                ];
            });
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN FILTER DATA
        |--------------------------------------------------------------------------
        */
        $users = $user->isAdmin()
            ? User::where('role', 'karyawan')->orderBy('name')->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | BADGE: Task hari ini (sidebar)
        |--------------------------------------------------------------------------
        */
        $baseTodayQuery = Task::query();

        if ($user->isKaryawan()) {
            $baseTodayQuery->where('assigned_to', $user->id);
        }

        // kalau admin sedang filter user, badge ikut filter juga (opsional tapi konsisten)
        if ($user->isAdmin() && $selectedUserId) {
            $baseTodayQuery->where('assigned_to', $selectedUserId);
        }

        $todayTasksCount = (clone $baseTodayQuery)
            ->where(function ($q) use ($today) {
                $q->whereDate('start_date', $today)
                  ->orWhereDate('deadline', $today);
            })
            ->where('status', '!=', 'done')
            ->count();

        return view('dashboard.index', [
            'tasks'           => $tasks,
            'routineTasks'    => $routineTasks,
            'users'           => $users,
            'staffSnapshots'  => $staffSnapshots,

            'totalTasks'      => $totalTasks,
            'doneTasks'       => $doneTasks,
            'progressTasks'   => $progressTasks,

            'overdueCount'    => $overdueCount,
            'overdueTasks'    => $overdueTasks,
            'upcomingTasks'   => $upcomingTasks,

            'todayTasksCount' => $todayTasksCount,
        ]);
    }
}
