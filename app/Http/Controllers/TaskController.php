<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskLog;
use App\Models\RoutineTask;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * List task
     * - Admin: lihat semua task tambahan
     * - Karyawan: lihat task tambahan miliknya + task rutin hari ini
     */
    public function index()
    {
        $user = auth()->user();

        // Task tambahan
        $tasks = Task::with('user')
            ->when($user->isKaryawan(), fn ($q) => $q->where('assigned_to', $user->id))
            ->latest()
            ->get();

        // Task rutin hanya untuk karyawan
        $routineTasks = collect();
        if ($user->isKaryawan()) {
            $routineTasks = RoutineTask::where('user_id', $user->id)
                ->where('is_active', true)
                ->with('todayCheck')
                ->get();
        }

        return view('tasks.index', compact('tasks', 'routineTasks'));
    }

    /**
     * Form create task (KARYAWAN)
     */
    public function create()
    {
        abort_unless(auth()->user()->isKaryawan(), 403);
        return view('tasks.create');
    }

    /**
     * Store task (KARYAWAN)
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->isKaryawan(), 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'start_date'  => 'required|date',
            'deadline'    => 'required|date|after_or_equal:start_date',
        ]);

        Task::create([
            ...$validated,
            'assigned_to' => $user->id,
            'status'      => Task::STATUS_PENDING,
            'progress'    => 0,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task berhasil dibuat 🚀');
    }

    /**
     * Detail task
     * - Admin boleh lihat semua
     * - Karyawan hanya miliknya
     */
    public function show(Task $task)
    {
        $this->authorizeTaskView($task);

        $task->load(['user', 'logs.user']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Form edit task (KARYAWAN - pemilik)
     */
    public function edit(Task $task)
    {
        $this->authorizeTaskOwner($task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update task (KARYAWAN - pemilik)
     */
    public function update(Request $request, Task $task)
    {
        $this->authorizeTaskOwner($task);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'start_date'  => 'required|date',
            'deadline'    => 'required|date|after_or_equal:start_date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task berhasil diperbarui ✨');
    }

    /**
     * Update progress (KARYAWAN - pemilik)
     */
    public function updateProgress(Request $request, Task $task)
    {
        $this->authorizeTaskOwner($task);

        $validated = $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'note'     => 'nullable|string|max:500',
        ]);

        if ($validated['progress'] < $task->progress) {
            return back()->withErrors([
                'progress' => 'Progress tidak boleh mundur ⛔',
            ]);
        }

        $task->update([
            'progress' => $validated['progress'],
            'status'   => $validated['progress'] == 100
                ? Task::STATUS_DONE
                : Task::STATUS_PROGRESS,
        ]);

        TaskLog::create([
            'task_id'  => $task->id,
            'user_id'  => auth()->id(),
            'progress' => $validated['progress'],
            'note'     => $validated['note'] ?? null,
        ]);

        return back()->with('success', 'Progress berhasil diperbarui 🚀');
    }

    /**
     * Delete task (KARYAWAN - pemilik)
     */
    public function destroy(Task $task)
    {
        $this->authorizeTaskOwner($task);

        $task->logs()->delete();
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task berhasil dihapus 🗑️');
    }

    // =========================================================
    // AUTH HELPERS (dipisah biar jelas)
    // =========================================================

    /**
     * Admin boleh view semua, karyawan hanya view miliknya
     */
    private function authorizeTaskView(Task $task): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) return;

        if ($task->assigned_to !== $user->id) {
            abort(403, 'Ini bukan task kamu');
        }
    }

    /**
     * Hanya karyawan pemilik yang boleh edit/update/progress/delete
     * Admin TIDAK boleh modify task tambahan (hanya monitoring)
     */
    private function authorizeTaskOwner(Task $task): void
    {
        $user = auth()->user();

        abort_unless($user->isKaryawan(), 403);

        if ($task->assigned_to !== $user->id) {
            abort(403, 'Ini bukan task kamu');
        }
    }
}
