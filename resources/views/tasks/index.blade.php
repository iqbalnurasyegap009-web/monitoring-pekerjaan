@extends('layouts.app')

@section('title', 'Daftar Task')

@section('content')
@php
    $user = auth()->user();

    $total    = $tasks->count();
    $progress = $tasks->where('status', 'progress')->count();
    $done     = $tasks->where('status', 'done')->count();

    // untuk empty state table
    $colspan = $user->isAdmin() ? 6 : 5;
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Daftar Task
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola task tambahan & pantau progres kerja kamu
            </p>
        </div>

        {{-- KARYAWAN SAJA --}}
        @if(! $user->isAdmin())
            <a href="{{ route('tasks.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-2xl
                      bg-[#970d4b] px-4 py-2.5 text-sm font-semibold text-white
                      shadow-sm ring-1 ring-black/5 hover:brightness-110 transition">
                <i class="fa-solid fa-plus"></i>
                Tambah Task
            </a>
        @endif
    </div>

    {{-- ================= STATISTIK ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-3xl bg-white p-5 ring-1 ring-black/5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Task</p>
                <span class="h-9 w-9 rounded-2xl bg-slate-50 ring-1 ring-slate-100 flex items-center justify-center text-slate-500">
                    <i class="fa-solid fa-list-check"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $total }}</p>
        </div>

        <div class="rounded-3xl bg-white p-5 ring-1 ring-black/5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Sedang Dikerjakan</p>
                <span class="h-9 w-9 rounded-2xl bg-amber-50 ring-1 ring-amber-100 flex items-center justify-center text-amber-600">
                    <i class="fa-solid fa-spinner"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $progress }}</p>
        </div>

        <div class="rounded-3xl bg-white p-5 ring-1 ring-black/5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Selesai</p>
                <span class="h-9 w-9 rounded-2xl bg-emerald-50 ring-1 ring-emerald-100 flex items-center justify-center text-emerald-600">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $done }}</p>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- ================= TASK RUTIN (KARYAWAN) ================= --}}
    {{-- ========================================================= --}}
        @if($user->isKaryawan())
            <div class="rounded-3xl bg-white p-6 ring-1 ring-black/5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">
                            Task Rutin Hari Ini
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Checklist cepat untuk aktivitas rutin harian kamu
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100">
                            🔁 Rutin
                        </span>

                        @php
                            $rtTotal = isset($routineTasks) ? $routineTasks->count() : 0;
                            $rtDone  = isset($routineTasks) ? $routineTasks->filter(fn($r)=>$r->isCheckedToday())->count() : 0;
                        @endphp

                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 ring-1 ring-slate-200">
                            {{ $rtDone }}/{{ $rtTotal }} selesai
                        </span>
                    </div>
                </div>

                @if(isset($routineTasks) && $routineTasks->count())
                    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-3">
                        @foreach($routineTasks as $routine)
                            @php
                                $checked = $routine->isCheckedToday();

                                $card = $checked
                                    ? 'bg-emerald-50 ring-emerald-100'
                                    : 'bg-slate-50 ring-slate-200';

                                $titleStyle = $checked
                                    ? 'text-slate-500 line-through'
                                    : 'text-slate-900';

                                $badge = $checked
                                    ? 'bg-emerald-600 text-white'
                                    : 'bg-amber-50 text-amber-700 ring-1 ring-amber-100';
                            @endphp

                            <form method="POST" action="{{ route('routine-tasks.check', $routine->id) }}">
                                @csrf

                                <button type="submit"
                                        class="w-full text-left rounded-3xl p-4 ring-1 shadow-sm transition hover:brightness-[0.99] {{ $card }}">
                                    <div class="flex items-start gap-4">
                                        <div class="mt-0.5">
                                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl
                                                        bg-white ring-1 ring-black/5">
                                                <i class="fa-solid {{ $checked ? 'fa-circle-check text-emerald-600' : 'fa-circle text-slate-400' }} text-xl"></i>
                                            </span>
                                        </div>

                                        <div class="flex-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <div class="font-extrabold tracking-tight {{ $titleStyle }}">
                                                        {{ $routine->title }}
                                                    </div>

                                                    @if(!empty($routine->description))
                                                        <p class="mt-1 text-sm text-slate-500">
                                                            {{ $routine->description }}
                                                        </p>
                                                    @endif
                                                </div>

                                                <span class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold {{ $badge }}">
                                                    {{ $checked ? 'Sudah' : 'Belum' }}
                                                </span>
                                            </div>

                                            <div class="mt-3 text-xs text-slate-500 flex items-center gap-2">
                                                <i class="fa-regular fa-clock"></i>
                                                <span>
                                                    {{ $checked ? 'Sudah dicentang hari ini' : 'Klik untuk checklist' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-3xl bg-white ring-1 ring-slate-100 p-8 text-center">
                        <div class="text-slate-400 text-sm">
                            🎉 Tidak ada task rutin untuk kamu saat ini
                        </div>
                    </div>
                @endif
            </div>
        @endif

    {{-- ================= TABLE TASK TAMBAHAN ================= --}}
    <div class="rounded-3xl bg-white ring-1 ring-black/5 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">
                        Monitoring Task Tambahan
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Klik judul untuk melihat detail task
                    </p>
                </div>

                <div class="text-xs text-slate-500">
                    Total: <span class="font-semibold text-slate-700">{{ $total }}</span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Judul</th>

                        @if($user->isAdmin())
                            <th class="px-6 py-4 text-left font-semibold">Karyawan</th>
                        @endif

                        <th class="px-6 py-4 text-center font-semibold">Status</th>
                        <th class="px-6 py-4 text-center font-semibold">Progress</th>
                        <th class="px-6 py-4 text-center font-semibold whitespace-nowrap">Deadline</th>
                        <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($tasks as $task)
                        @php
                            $status = $task->status ?? 'pending';

                            $statusClasses = match($status) {
                                'pending'  => 'bg-slate-100 text-slate-700 ring-slate-200',
                                'progress' => 'bg-amber-50 text-amber-800 ring-amber-100',
                                'done'     => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                default    => 'bg-slate-100 text-slate-700 ring-slate-200',
                            };

                            $deadlinePast = $task->deadline?->isPast() && $status !== 'done';

                            // clamp progress 0..100 biar bar aman
                            $p = (int) ($task->progress ?? 0);
                            $p = max(0, min(100, $p));

                            // warna bar ikut status
                            $barClass = match($status) {
                                'done'     => 'bg-emerald-500',
                                'progress' => 'bg-[#013673]',
                                default    => 'bg-slate-400',
                            };

                            // kepemilikan task (fallback)
                            $ownerId = $task->assigned_to ?? $task->user_id ?? null;
                            $isOwner = $user->isKaryawan() && $ownerId === $user->id;
                        @endphp

                        <tr class="hover:bg-slate-50/70 transition">
                            {{-- Judul --}}
                            <td class="px-6 py-4">
                                <a href="{{ route('tasks.show', $task->id) }}"
                                   class="font-semibold text-slate-900 hover:text-[#970d4b] transition">
                                    {{ $task->title }}
                                </a>
                                <div class="mt-1 text-xs text-slate-500">
                                    #{{ $task->id }}
                                </div>
                            </td>

                            {{-- Karyawan --}}
                            @if($user->isAdmin())
                                <td class="px-6 py-4 text-slate-700">
                                    {{ $task->user->name ?? '-' }}
                                </td>
                            @endif

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                             text-xs font-semibold ring-1 {{ $statusClasses }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            {{-- Progress --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-3">
                                    <div class="w-32 sm:w-40 bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="{{ $barClass }} h-2 rounded-full"
                                             style="width: {{ $p }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700 w-10 text-right">
                                        {{ $p }}%
                                    </span>
                                </div>
                            </td>

                            {{-- Deadline --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center gap-2 text-sm
                                             {{ $deadlinePast ? 'text-rose-600 font-semibold' : 'text-slate-700' }}">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $task->deadline?->format('d M Y') ?? '-' }}
                                </span>

                                @if($deadlinePast)
                                    <div class="mt-1 text-xs text-rose-500 font-semibold">
                                        Lewat deadline
                                    </div>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-3">
                                    <a href="{{ route('tasks.show', $task->id) }}"
                                       class="text-sm font-semibold text-[#013673] hover:underline">
                                        Detail
                                    </a>

                                    @if($isOwner)
                                        <form action="{{ route('tasks.destroy', $task->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus task ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-sm font-semibold text-rose-600 hover:text-rose-700 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colspan }}" class="px-6 py-12 text-center">
                                <div class="text-slate-400 text-sm">😴 Belum ada task</div>
                                @if(! $user->isAdmin())
                                    <a href="{{ route('tasks.create') }}"
                                       class="mt-3 inline-flex items-center gap-2 rounded-2xl
                                              bg-[#970d4b] px-4 py-2 text-sm font-semibold text-white
                                              hover:brightness-110 transition">
                                        <i class="fa-solid fa-plus"></i>
                                        Buat task pertama
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
