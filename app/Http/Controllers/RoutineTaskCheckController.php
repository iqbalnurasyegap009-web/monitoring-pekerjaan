<?php

namespace App\Http\Controllers;

use App\Models\RoutineTask;
use App\Models\RoutineTaskCheck;
use App\Models\RoutineTaskLog;

class RoutineTaskCheckController extends Controller
{
    public function toggle(RoutineTask $routineTask)
    {
        $user = auth()->user();

        // Hanya karyawan pemilik task
        abort_unless($routineTask->user_id === $user->id, 403);

        // Pastikan task aktif
        if (! $routineTask->is_active) {
            return back()->withErrors(['task' => 'Task rutin ini sudah tidak aktif']);
        }

        $today = now()->toDateString();

        // ✅ Pastikan $check dibuat dulu (ini yang bikin error kalau hilang)
        $check = RoutineTaskCheck::firstOrCreate([
            'routine_task_id' => $routineTask->id,
            'user_id'         => $user->id,
            'date'            => $today,
        ], [
            'is_checked' => false,
        ]);

        // ✅ Toggle + checked_at konsisten
        $newChecked = ! $check->is_checked;

        $check->update([
            'is_checked' => $newChecked,
            'checked_at' => $newChecked ? now() : null,
        ]);

        // ✅ Sinkron log (buat saat check, hapus saat uncheck)
        if ($newChecked) {
            RoutineTaskLog::firstOrCreate([
                'routine_task_id' => $routineTask->id,
                'user_id'         => $user->id,
                'activity_date'   => $today,
            ]);
        } else {
            RoutineTaskLog::where('routine_task_id', $routineTask->id)
                ->where('user_id', $user->id)
                ->whereDate('activity_date', $today)
                ->delete();
        }

        return back();
    }
}
