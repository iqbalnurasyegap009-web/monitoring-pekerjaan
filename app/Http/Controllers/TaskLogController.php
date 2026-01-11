<?php

namespace App\Http\Controllers;

use App\Models\TaskLog;
use Illuminate\Http\Request;
use App\Notifications\AdminNoteAdded;
use App\Services\PushService;

class TaskLogController extends Controller
{
    /**
     * Admin menambahkan / mengubah catatan pada riwayat progress
     */
    public function updateAdminNote(Request $request, TaskLog $log, PushService $push)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'admin_note' => 'required|string|max:1000',
            'send_email' => 'sometimes|boolean', // ✅ lebih tepat daripada nullable
        ]);

        $sendEmail = $request->boolean('send_email');

        // pastikan relasi ada (task + user pemilik task)
        $log->loadMissing(['task.user']);

        $task = $log->task;
        $karyawan = $task?->user;

        if (!$task || !$karyawan) {
            return back()->withErrors([
                'task' => 'Task atau karyawan pemilik task tidak ditemukan.',
            ]);
        }

        // simpan catatan admin
        $log->update([
            'admin_note' => $validated['admin_note'],
            'admin_id'   => auth()->id(),
        ]);

        // 1) Notif web (database) + optional email
        $karyawan->notify(new AdminNoteAdded(
            $task,
            $log,
            auth()->user(),
            $sendEmail
        ));

        // 2) Push ke HP (FCM)
        $push->sendToUser(
            $karyawan->id,
            '📌 Catatan Admin',
            $validated['admin_note'],
            [
                'type'     => 'admin_note',
                'task_id'  => (string) $task->id,
                'url'      => route('tasks.show', $task->id),
                'progress' => (string) ($log->progress ?? 0),
            ]
        );

        return back()->with(
            'success',
            $sendEmail
                ? 'Catatan admin tersimpan. Notif web + push + email dikirim ✅'
                : 'Catatan admin tersimpan. Notif web + push dikirim ✅'
        );
    }
}
