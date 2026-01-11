<?php

namespace App\Http\Controllers;

use App\Models\RoutineTaskLog;
use Illuminate\Http\Request;

class RoutineTaskLogController extends Controller
{
    /**
     * Admin menambahkan catatan ke task rutin (riwayat harian)
     */
public function updateAdminNote(Request $request, RoutineTaskLog $log)
{
    abort_unless(auth()->user()->isAdmin(), 403);

    $request->validate([
        'admin_note' => 'required|string|max:1000',
    ]);

    $log->update([
        'admin_note' => $request->admin_note,
        'admin_id'   => auth()->id(),
    ]);

    /**
     * 🔔 NOTIFIKASI KE KARYAWAN PEMILIK TASK RUTIN
     */
    $karyawan = $log->user;

    if ($karyawan) {
        $karyawan->notify(
            new AdminNoteAdded(
                $log->routineTask,
                $log,
                auth()->user()
            )
        );
    }

    return back()->with('success', 'Catatan admin pada task rutin berhasil dikirim.');
}
}
