@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $user = auth()->user();

    // Safe date: kalau translatedFormat belum jalan, fallback ke format biasa
    $today = method_exists(now(), 'translatedFormat')
        ? now()->translatedFormat('l, d F Y')
        : now()->format('l, d M Y');

    $unreadCount = $user->unreadNotifications->count();
@endphp

{{-- ================= HEADER ================= --}}
<div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
            Dashboard
        </h1>
        <p class="text-sm text-slate-500">
            Ringkasan aktivitas dan monitoring sistem
        </p>
    </div>

    <div class="flex flex-col sm:items-end gap-2">
        <div class="text-xs text-slate-500">
            {{ $today }}
        </div>

        {{-- Quick actions --}}
        <div class="flex gap-2">
            <a href="{{ route('tasks.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl bg-white ring-1 ring-black/5 px-4 py-2 text-sm font-semibold text-slate-700
                      hover:bg-slate-50 transition">
                <i class="fa-solid fa-list-check text-slate-400"></i>
                Lihat Task
            </a>

            @if($user->isKaryawan())
                <a href="{{ route('tasks.create') }}"
                   class="inline-flex items-center gap-2 rounded-2xl bg-[#970d4b] px-4 py-2 text-sm font-semibold text-white
                          hover:brightness-110 transition">
                    <i class="fa-solid fa-plus"></i>
                    Tambah
                </a>
            @endif
        </div>
    </div>
</div>

{{-- ================= NOTIFICATION (KARYAWAN ONLY) ================= --}}
@if($user->isKaryawan() && $unreadCount)
    <div class="mb-8 rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-semibold text-slate-900">Pemberitahuan</h3>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">
                            {{ $unreadCount }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Catatan admin untuk task kamu</p>
                </div>
            </div>

            <form method="POST" action="{{ route('notifications.read') }}">
                @csrf
                <button class="text-xs font-semibold text-blue-700 hover:text-blue-900 hover:underline">
                    Tandai semua dibaca
                </button>
            </form>
        </div>

        <div class="p-6 space-y-3">
            @foreach($user->unreadNotifications as $notif)
                @php
                    $taskTitle = $notif->data['task_title'] ?? 'Task';
                    $adminNote = $notif->data['admin_note'] ?? '-';
                    $taskId    = $notif->data['task_id'] ?? null; // kalau ada
                @endphp

                <div class="rounded-2xl bg-slate-50 ring-1 ring-black/5 p-4 hover:bg-slate-50/70 transition">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">
                                @if($taskId)
                                    <a href="{{ route('tasks.show', $taskId) }}" class="hover:underline">
                                        {{ $taskTitle }}
                                    </a>
                                @else
                                    {{ $taskTitle }}
                                @endif
                            </p>

                            <p class="text-sm text-slate-600 mt-1">
                                {{ $adminNote }}
                            </p>

                            <p class="text-xs text-slate-400 mt-2">
                                {{ $notif->created_at->diffForHumans() }}
                            </p>
                        </div>

                        @if($taskId)
                            <a href="{{ route('tasks.show', $taskId) }}"
                               class="shrink-0 inline-flex items-center gap-2 text-xs font-semibold text-slate-700 hover:text-slate-900">
                                Detail <i class="fa-solid fa-arrow-right text-slate-400"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- ================= SUMMARY ================= --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Task</p>
            <span class="h-10 w-10 rounded-2xl bg-slate-50 ring-1 ring-black/5 flex items-center justify-center text-slate-500">
                <i class="fa-solid fa-layer-group"></i>
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3 text-slate-900">
            {{ $totalTasks }}
        </p>
        <p class="text-xs text-slate-500 mt-1">Jumlah seluruh task yang tersedia</p>
    </div>

    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Task Selesai</p>
            <span class="h-10 w-10 rounded-2xl bg-emerald-50 ring-1 ring-emerald-100 flex items-center justify-center text-emerald-700">
                <i class="fa-solid fa-circle-check"></i>
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3 text-emerald-700">
            {{ $doneTasks }}
        </p>
        <p class="text-xs text-slate-500 mt-1">Task yang sudah ditandai selesai</p>
    </div>

    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Task Berjalan</p>
            <span class="h-10 w-10 rounded-2xl bg-blue-50 ring-1 ring-blue-100 flex items-center justify-center text-blue-700">
                <i class="fa-solid fa-spinner"></i>
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3 text-blue-700">
            {{ $progressTasks }}
        </p>
        <p class="text-xs text-slate-500 mt-1">Task yang sedang dikerjakan</p>
    </div>

</div>

        {{-- ================= DEADLINE WIDGET ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">

            {{-- OVERDUE --}}
            <div class="rounded-3xl bg-white ring-1 ring-black/5 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <span class="h-10 w-10 rounded-2xl bg-rose-50 ring-1 ring-rose-100
                                    flex items-center justify-center text-rose-600">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </span>
                        <div>
                            <h3 class="font-extrabold text-slate-900">Overdue</h3>
                            <p class="text-xs text-slate-500">Lewat dari deadline</p>
                        </div>
                    </div>

                    <span class="text-sm font-semibold px-3 py-1 rounded-full
                                bg-rose-50 text-rose-700 ring-1 ring-rose-100">
                        {{ $overdueCount }}
                    </span>
                </div>

                @forelse($overdueTasks as $task)
                    <a href="{{ route('tasks.show', $task->id) }}"
                    class="block rounded-2xl px-4 py-3 mb-2
                            ring-1 ring-slate-100 hover:bg-slate-50 transition">
                        <div class="font-semibold text-slate-900">
                            {{ $task->title }}
                        </div>
                        <div class="text-xs text-rose-600 mt-1">
                            Deadline: {{ $task->deadline->format('d M Y') }}
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">
                        🎉 Tidak ada task yang terlambat
                    </p>
                @endforelse
            </div>

            {{-- DEADLINE TERDEKAT --}}
            <div class="rounded-3xl bg-white ring-1 ring-black/5 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-10 w-10 rounded-2xl bg-amber-50 ring-1 ring-amber-100
                                flex items-center justify-center text-amber-600">
                        <i class="fa-solid fa-clock"></i>
                    </span>
                    <div>
                        <h3 class="font-extrabold text-slate-900">Deadline Terdekat</h3>
                        <p class="text-xs text-slate-500">Task yang harus segera dikerjakan</p>
                    </div>
                </div>

                @forelse($upcomingTasks as $task)
                    @php
                        // ✅ Dibulatkan (integer) karena dihitung per tanggal (startOfDay)
                        $daysLeft = now()->startOfDay()->diffInDays($task->deadline->startOfDay(), false);

                        $urgency = $daysLeft <= 1
                            ? 'text-rose-600'
                            : ($daysLeft <= 3 ? 'text-amber-600' : 'text-slate-600');

                        // label biar enak dibaca
                        $daysLabel = $daysLeft <= 0 ? 'Hari ini' : $daysLeft.' hari lagi';
                    @endphp

                    <a href="{{ route('tasks.show', $task->id) }}"
                    class="block rounded-2xl px-4 py-3 mb-2
                            ring-1 ring-slate-100 hover:bg-slate-50 transition">
                        <div class="font-semibold text-slate-900">
                            {{ $task->title }}
                        </div>
                        <div class="text-xs mt-1 {{ $urgency }}">
                            {{ $task->deadline->format('d M Y') }}
                            · {{ $daysLabel }}
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">
                        Tidak ada deadline terdekat
                    </p>
                @endforelse
            </div>

        </div>

{{-- ================================================= --}}
{{-- ================= ADMIN VIEW =================== --}}
{{-- ================================================= --}}
@if($user->isAdmin())

    {{-- ================= FILTER (ADMIN) ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6 mb-8">
        <div class="flex items-start justify-between gap-6 flex-col lg:flex-row">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Filter Monitoring</h2>
                <p class="text-sm text-slate-500">Sekali pilih karyawan, langsung tampil Task Tambahan + Task Rutin</p>
            </div>

            <form method="GET" class="w-full lg:w-auto flex flex-col sm:flex-row gap-3 sm:items-end">
                <div class="w-full sm:w-72">
                    <label class="block text-xs text-slate-500 mb-1">Karyawan</label>
                    <select name="user"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 px-3 py-2 text-sm
                                   focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(request('user')==$u->id)>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button
                        class="w-full sm:w-auto px-5 py-2.5 rounded-2xl bg-blue-600 text-white text-sm font-semibold
                               shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                        Terapkan
                    </button>

                    @if(request()->filled('user'))
                        <a href="{{ route('dashboard') }}"
                           class="w-full sm:w-auto px-5 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-semibold
                                  hover:bg-slate-200 transition text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ================= SNAPSHOT PER KARYAWAN (GABUNGAN) ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6 mb-8">
        <div class="flex items-start justify-between gap-4 flex-col sm:flex-row sm:items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Monitoring per Karyawan</h2>
                <p class="text-sm text-slate-500">Gabungan Task Tambahan & Task Rutin (hari ini)</p>
            </div>

            <a href="{{ route('routine-tasks.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl bg-white ring-1 ring-black/5 px-4 py-2 text-sm font-semibold text-slate-700
                      hover:bg-slate-50 transition">
                <i class="fa-solid fa-repeat text-slate-400"></i>
                Kelola Task Rutin
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[980px]">
                <thead class="text-slate-500 border-b border-slate-100 bg-slate-50">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold">Karyawan</th>
                        <th class="py-3 px-4 text-center font-semibold">Tambahan</th>
                        <th class="py-3 px-4 text-center font-semibold">Progress</th>
                        <th class="py-3 px-4 text-center font-semibold">Done</th>
                        <th class="py-3 px-4 text-center font-semibold">Rutin</th>
                        <th class="py-3 px-4 text-center font-semibold">Status Rutin</th>
                        <th class="py-3 px-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($staffSnapshots as $s)
                        @php
                            $routineBadge = $s->routine_total == 0
                                ? 'bg-slate-50 text-slate-700 ring-slate-200'
                                : ($s->routine_unchecked > 0
                                    ? 'bg-amber-50 text-amber-800 ring-amber-100'
                                    : 'bg-emerald-50 text-emerald-700 ring-emerald-100');
                        @endphp

                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-4 font-semibold text-slate-900">
                                {{ $s->name }}
                            </td>

                            <td class="py-4 px-4 text-center font-semibold text-slate-900">
                                {{ $s->total_tasks }}
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                                    {{ $s->progress_tasks }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                                    {{ $s->done_tasks }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center font-semibold text-slate-900">
                                {{ $s->routine_checked }}/{{ $s->routine_total }}
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold ring-1 {{ $routineBadge }}">
                                    @if($s->routine_total == 0)
                                        Tidak ada rutin
                                    @elseif($s->routine_unchecked > 0)
                                        Belum lengkap
                                    @else
                                        Sudah lengkap
                                    @endif
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center">
                                <a href="{{ route('dashboard', ['user' => $s->id]) }}"
                                   class="text-sm font-semibold text-[#013673] hover:underline">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-500">Tidak ada data karyawan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= MONITORING TASK TAMBAHAN ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6 mb-8">
        <div class="flex items-start justify-between gap-4 flex-col sm:flex-row sm:items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Monitoring Task Tambahan</h2>
                <p class="text-sm text-slate-500">Pantau progres task tambahan karyawan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[760px]">
                <thead class="text-slate-500 border-b border-slate-100 bg-slate-50">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold">Judul</th>
                        <th class="text-left py-3 px-4 font-semibold">Karyawan</th>
                        <th class="py-3 px-4 font-semibold">Progress</th>
                        <th class="py-3 px-4 text-center font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($tasks as $task)
                        @php
                            $status = $task->status ?? 'pending';

                            $badge = match($status) {
                                'done' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                'progress' => 'bg-blue-50 text-blue-700 ring-blue-100',
                                default => 'bg-slate-50 text-slate-700 ring-slate-200',
                            };

                            $p = (int) ($task->progress ?? 0);
                            $p = max(0, min(100, $p));

                            $bar = match($status) {
                                'done' => 'bg-emerald-500',
                                'progress' => 'bg-blue-600',
                                default => 'bg-slate-400',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-4 font-semibold text-slate-900">
                                <a href="{{ route('tasks.show', $task->id) }}" class="hover:underline">
                                    {{ $task->title }}
                                </a>
                            </td>

                            <td class="py-4 px-4 text-slate-700">
                                {{ $task->user->name ?? '-' }}
                            </td>

                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="{{ $bar }} h-2 rounded-full" style="width: {{ $p }}%"></div>
                                    </div>
                                    <div class="text-xs font-semibold text-slate-600 w-12 text-right">
                                        {{ $p }}%
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                             text-xs font-semibold ring-1 {{ $badge }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-500">Tidak ada data task tambahan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= MONITORING TASK RUTIN (A2) ================= --}}
    @php
        $rtTotal   = $routineTasks->count();
        $rtChecked = $routineTasks->filter(fn ($rt) => (bool) ($rt->todayCheck ?? null))->count();
        $rtUncheck = max(0, $rtTotal - $rtChecked);
        $rtPercent = $rtTotal > 0 ? round(($rtChecked / $rtTotal) * 100) : 0;
    @endphp

    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6 mb-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-5">

            <div>
                <h2 class="text-lg font-semibold text-slate-900">Monitoring Task Rutin</h2>
                <p class="text-sm text-slate-500">Checklist harian karyawan (hari ini)</p>

                <div class="mt-4 max-w-md">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span>Progress hari ini</span>
                        <span class="font-semibold text-slate-700">{{ $rtPercent }}%</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                        <div class="h-2 rounded-full bg-blue-600" style="width: {{ $rtPercent }}%"></div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:items-end gap-3">
                <div class="flex flex-wrap gap-2 justify-start sm:justify-end">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                                 bg-slate-50 text-slate-700 ring-1 ring-slate-200">
                        Total: <span class="text-slate-900">{{ $rtTotal }}</span>
                    </span>

                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                                 bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                        Sudah: <span class="text-emerald-900">{{ $rtChecked }}</span>
                    </span>

                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                                 bg-amber-50 text-amber-800 ring-1 ring-amber-100">
                        Belum: <span class="text-amber-900">{{ $rtUncheck }}</span>
                    </span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[780px]">
                <thead class="text-slate-500 border-b border-slate-100 bg-slate-50">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold">Judul</th>
                        <th class="text-left py-3 px-4 font-semibold">Karyawan</th>
                        <th class="py-3 px-4 text-center font-semibold">Status Hari Ini</th>
                        <th class="py-3 px-4 text-center font-semibold">Aktif</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($routineTasks as $rt)
                        @php
                            $checkedToday = (bool) ($rt->todayCheck ?? null);

                            $badgeToday = $checkedToday
                                ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
                                : 'bg-amber-50 text-amber-800 ring-amber-100';

                            $badgeActive = $rt->is_active
                                ? 'bg-blue-50 text-blue-700 ring-blue-100'
                                : 'bg-slate-100 text-slate-700 ring-slate-200';
                        @endphp

                        <tr class="{{ $checkedToday ? 'hover:bg-slate-50/70' : 'bg-amber-50/30 hover:bg-amber-50/50' }} transition">
                            <td class="py-4 px-4">
                                <div class="font-semibold text-slate-900">{{ $rt->title }}</div>
                                @if(!empty($rt->description))
                                    <div class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $rt->description }}</div>
                                @endif
                            </td>

                            <td class="py-4 px-4 text-slate-700">
                                {{ $rt->user->name ?? '-' }}
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                             text-xs font-semibold ring-1 {{ $badgeToday }}">
                                    <i class="fa-solid {{ $checkedToday ? 'fa-circle-check' : 'fa-circle-minus' }} mr-1"></i>
                                    {{ $checkedToday ? 'Sudah' : 'Belum' }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                             text-xs font-semibold ring-1 {{ $badgeActive }}">
                                    {{ $rt->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">🔁 Belum ada task rutin aktif</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@else

    {{-- ================= KARYAWAN VIEW ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6">
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900">Task Saya</h2>
            <p class="text-sm text-slate-500">Daftar task yang sedang kamu kerjakan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
                <thead class="text-slate-500 border-b">
                    <tr>
                        <th class="text-left py-3 pr-4">Judul</th>
                        <th class="py-3 pr-4">Progress</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($tasks as $task)
                        @php
                            $status = $task->status ?? 'pending';

                            $badge = match($status) {
                                'done' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                'progress' => 'bg-blue-50 text-blue-700 ring-blue-100',
                                default => 'bg-slate-50 text-slate-700 ring-slate-200',
                            };

                            $p = (int) ($task->progress ?? 0);
                            $p = max(0, min(100, $p));

                            $bar = match($status) {
                                'done' => 'bg-emerald-500',
                                'progress' => 'bg-blue-600',
                                default => 'bg-slate-400',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 pr-4 font-semibold text-slate-900">
                                <a href="{{ route('tasks.show', $task->id) }}" class="hover:underline">
                                    {{ $task->title }}
                                </a>
                            </td>

                            <td class="py-4 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="{{ $bar }} h-2 rounded-full"
                                             style="width: {{ $p }}%"></div>
                                    </div>
                                    <div class="text-xs font-semibold text-slate-600 w-12 text-right">
                                        {{ $p }}%
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full
                                             text-xs font-semibold ring-1 {{ $badge }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-slate-500">
                                Kamu belum punya task
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endif

@endsection
