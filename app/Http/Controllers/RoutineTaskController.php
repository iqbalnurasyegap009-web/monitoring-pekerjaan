<?php

namespace App\Http\Controllers;

use App\Models\RoutineTask;
use App\Models\User;
use Illuminate\Http\Request;

class RoutineTaskController extends Controller
{
    /**
     * List task rutin (ADMIN)
     */
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $routineTasks = RoutineTask::with(['user', 'creator'])
            ->latest()
            ->get();

        return view('routine_tasks.index', compact('routineTasks'));
    }

    /**
     * Form create task rutin (ADMIN)
     */
    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $employees = User::where('role', 'karyawan')->get();

        return view('routine_tasks.create', compact('employees'));
    }

    /**
     * Store task rutin (ADMIN)
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
        ]);

        RoutineTask::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id'     => $validated['user_id'],
            'created_by'  => auth()->id(),
            'is_active'   => true,
        ]);

        return redirect()
            ->route('routine-tasks.index')
            ->with('success', 'Task rutin berhasil ditambahkan ✅');
    }

    /**
     * Edit task rutin (ADMIN)
     */
    public function edit(RoutineTask $routineTask)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $employees = User::where('role', 'karyawan')->get();

        return view('routine_tasks.edit', compact('routineTask', 'employees'));
    }

    /**
     * Update task rutin (ADMIN)
     */
    public function update(Request $request, RoutineTask $routineTask)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
            'is_active'   => 'required|boolean',
        ]);

        $routineTask->update($validated);

        return redirect()
            ->route('routine-tasks.index')
            ->with('success', 'Task rutin berhasil diperbarui ✨');
    }

    /**
     * Delete task rutin (ADMIN)
     */
    public function destroy(RoutineTask $routineTask)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $routineTask->delete();

        return back()->with('success', 'Task rutin berhasil dihapus 🗑️');
    }
}
