<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\TaskLog;
use App\Models\RoutineTaskLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

// Export
use App\Exports\RekapTasksExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class RekapTaskController extends Controller
{
    /**
     * ===============================
     * REKAP VIEW (HANYA TASK TAMBAHAN)
     * ===============================
     */
    public function index(Request $request)
    {
        // ⚠️ Task rutin TIDAK ditampilkan di tabel
        $tasks = Task::with('user')
            ->when($request->filled('user'), fn ($q) =>
                $q->where('assigned_to', $request->user)
            )
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->filled('month'), fn ($q) =>
                $q->whereMonth('created_at', $request->month)
            )
            ->when($request->filled('year'), fn ($q) =>
                $q->whereYear('created_at', $request->year)
            )
            ->when($request->filled('from') && $request->filled('to'), fn ($q) =>
                $q->whereBetween('created_at', [
                    Carbon::parse($request->from)->startOfDay(),
                    Carbon::parse($request->to)->endOfDay(),
                ])
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('rekap-tasks.index', [
            'tasks' => $tasks,
            'users' => User::where('role', 'karyawan')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * ===============================
     * EXPORT EXCEL (TASK + RUTIN)
     * ===============================
     */
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new RekapTasksExport($request),
            'rekap-aktivitas-' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    /**
     * ===============================
     * EXPORT PDF (TASK + RUTIN)
     * ===============================
     */
    public function exportPdf(Request $request)
    {
        $jenis = $request->jenis;

        // ================= TASK LOG =================
        $taskLogs = collect();

        if (!$jenis || $jenis === 'task') {
            $taskLogs = TaskLog::with(['task', 'user', 'admin'])
                ->when($request->filled('user'), fn ($q) =>
                    $q->whereHas('task', fn ($qq) =>
                        $qq->where('assigned_to', $request->user)
                    )
                )
                ->when($request->filled('status'), fn ($q) =>
                    $q->whereHas('task', fn ($qq) =>
                        $qq->where('status', $request->status)
                    )
                )
                ->when($request->filled('from') && $request->filled('to'), fn ($q) =>
                    $q->whereBetween('created_at', [
                        Carbon::parse($request->from)->startOfDay(),
                        Carbon::parse($request->to)->endOfDay(),
                    ])
                )
                ->get();
        }

        // ================= ROUTINE LOG =================
        $routineLogs = collect();

        if (!$jenis || $jenis === 'routine') {
            $routineLogs = RoutineTaskLog::with(['routineTask', 'user', 'admin'])
                ->when($request->filled('user'), fn ($q) =>
                    $q->where('user_id', $request->user)
                )
                ->when($request->filled('from') && $request->filled('to'), fn ($q) =>
                    $q->whereBetween('activity_date', [
                        $request->from,
                        $request->to,
                    ])
                )
                ->get();
        }

        $pdf = PDF::loadView('rekap-tasks.pdf', [
            'taskLogs'    => $taskLogs,
            'routineLogs' => $routineLogs,
            'filter'      => $request,
        ])->setPaper('A4', 'landscape');

        return $pdf->download(
            'rekap-aktivitas-' . now()->format('Ymd_His') . '.pdf'
        );
    }
}
