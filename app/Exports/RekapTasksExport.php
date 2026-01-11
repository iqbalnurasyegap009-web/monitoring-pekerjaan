<?php

namespace App\Exports;

use App\Models\TaskLog;
use App\Models\RoutineTaskLog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\RoutineTaskCheck;
use Illuminate\Support\Facades\DB;

class RekapTasksExport implements FromCollection, WithHeadings
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

public function collection()
{
    $data  = collect();
    $jenis = $this->request->jenis;

    /*
    |------------------------------------------------------------------
    | TASK TAMBAHAN
    |------------------------------------------------------------------
    */
    if (!$jenis || $jenis === 'task') {
        $taskLogs = TaskLog::with(['task', 'user', 'admin'])
            ->when($this->request->filled('user'), function ($q) {
                $q->whereHas('task', fn ($qq) =>
                    $qq->where('assigned_to', $this->request->user)
                );
            })
            ->when($this->request->filled('status'), function ($q) {
                $q->whereHas('task', fn ($qq) =>
                    $qq->where('status', $this->request->status)
                );
            })
            ->when($this->request->filled('month'),
                fn ($q) => $q->whereMonth('created_at', $this->request->month)
            )
            ->when($this->request->filled('year'),
                fn ($q) => $q->whereYear('created_at', $this->request->year)
            )
            ->when(
                $this->request->filled('from') && $this->request->filled('to'),
                fn ($q) => $q->whereBetween('created_at', [
                    $this->request->from,
                    $this->request->to,
                ])
            )
            ->get()
            ->map(fn ($log) => [
                'jenis'       => 'Task Tambahan',
                'judul'       => $log->task?->title ?? '-',
                'karyawan'    => $log->user?->name ?? '-',
                'status'      => ucfirst($log->task?->status ?? '-'),
                'progress'    => $log->progress . '%',
                'catatan'     => $log->note ?? '-',
                'cat_admin'   => $log->admin_note ?? '-',
                'tanggal'     => $log->created_at,
                'tanggal_fmt' => $log->created_at->format('d-m-Y H:i'),
            ]);

        $data = $data->merge($taskLogs);
    }

    /*
    |------------------------------------------------------------------
    | TASK RUTIN
    |------------------------------------------------------------------
    */
if (!$jenis || $jenis === 'routine') {

    $routineRows = RoutineTaskCheck::query()
        ->select([
            'routine_task_checks.date as activity_date',
            'routine_tasks.title as routine_title',
            'users.name as user_name',
            'routine_task_checks.is_checked',
            'routine_task_checks.checked_at',
            'rtl.note as note',
            'rtl.admin_note as admin_note',
        ])
        ->join('routine_tasks', 'routine_tasks.id', '=', 'routine_task_checks.routine_task_id')
        ->join('users', 'users.id', '=', 'routine_task_checks.user_id')

        // ambil catatan dari logs kalau ada (left join)
        ->leftJoin('routine_task_logs as rtl', function ($join) {
            $join->on('rtl.routine_task_id', '=', 'routine_task_checks.routine_task_id')
                 ->on('rtl.user_id', '=', 'routine_task_checks.user_id')
                 ->on('rtl.activity_date', '=', 'routine_task_checks.date');
        })

        // FILTERS
        ->when($this->request->filled('user'),
            fn ($q) => $q->where('routine_task_checks.user_id', $this->request->user)
        )
        ->when($this->request->filled('month'),
            fn ($q) => $q->whereMonth('routine_task_checks.date', $this->request->month)
        )
        ->when($this->request->filled('year'),
            fn ($q) => $q->whereYear('routine_task_checks.date', $this->request->year)
        )
        ->when(
            $this->request->filled('from') && $this->request->filled('to'),
            fn ($q) => $q->whereBetween('routine_task_checks.date', [
                $this->request->from,
                $this->request->to,
            ])
        )

        // OPTIONAL: kalau kamu mau export hanya yang "Sudah dicentang"
        // ->where('routine_task_checks.is_checked', true)

        ->get()
        ->map(fn ($row) => [
            'jenis'       => 'Task Rutin',
            'judul'       => $row->routine_title ?? '-',
            'karyawan'    => $row->user_name ?? '-',
            'status'      => $row->is_checked ? 'Sudah' : 'Belum',
            'progress'    => $row->is_checked ? '✓' : '-',
            'catatan'     => $row->note ?? '-',
            'cat_admin'   => $row->admin_note ?? '-',
            'tanggal'     => \Carbon\Carbon::parse($row->activity_date),
            'tanggal_fmt' => \Carbon\Carbon::parse($row->activity_date)->format('d-m-Y'),
        ]);

    $data = $data->merge($routineRows);
}
    return $data
        ->sortBy('tanggal')
        ->values()
        ->map(fn ($row) => [
            $row['jenis'],
            $row['judul'],
            $row['karyawan'],
            $row['status'],
            $row['progress'],
            $row['catatan'],
            $row['cat_admin'],
            $row['tanggal_fmt'],
        ]);
}


    public function headings(): array
    {
        return [
            'Jenis Kegiatan',
            'Judul Kegiatan',
            'Karyawan',
            'Status',
            'Progress',
            'Catatan Karyawan',
            'Catatan Admin',
            'Tanggal',
        ];
    }
}
