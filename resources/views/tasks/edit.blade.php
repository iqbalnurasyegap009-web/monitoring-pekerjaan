@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-3xl">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            ✏️ Edit Task
        </h1>

        <a href="{{ route('tasks.show', $task->id) }}"
           class="text-sm text-gray-600 hover:text-gray-800">
            ← Kembali
        </a>
    </div>

    {{-- Card --}}
    <div class="bg-white shadow rounded-lg p-6">

        {{-- Error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Judul Task</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $task->title) }}"
                       class="w-full border rounded-lg px-3 py-2"
                       required>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          class="w-full border rounded-lg px-3 py-2">{{ old('description', $task->description) }}</textarea>
            </div>

            {{-- Assign --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Assign ke Karyawan</label>
                <select name="assigned_to"
                        class="w-full border rounded-lg px-3 py-2"
                        required>
                    @foreach($karyawans as $user)
                        <option value="{{ $user->id }}"
                            {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Priority --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Prioritas</label>
                <select name="priority"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="low" {{ $task->priority === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ $task->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ $task->priority === 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>

            {{-- Tanggal --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Mulai</label>
                    <input type="date"
                           name="start_date"
                           value="{{ old('start_date', $task->start_date->toDateString()) }}"
                           class="w-full border rounded-lg px-3 py-2"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Deadline</label>
                    <input type="date"
                           name="deadline"
                           value="{{ old('deadline', $task->deadline->toDateString()) }}"
                           class="w-full border rounded-lg px-3 py-2"
                           required>
                </div>
            </div>

            {{-- Status (ADMIN ONLY) --}}
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="progress" {{ $task->status === 'progress' ? 'selected' : '' }}>Progress</option>
                    <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-2">
                <a href="{{ route('tasks.show', $task->id) }}"
                   class="px-4 py-2 border rounded-lg">
                    Batal
                </a>

                <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg">
                    Update Task ✨
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
