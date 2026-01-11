@extends('layouts.app')

@section('title', 'Detail Task')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex items-start gap-3">
                <span class="hidden sm:inline-flex h-10 w-10 items-center justify-center rounded-2xl
                             bg-slate-50 ring-1 ring-slate-100 text-slate-500">
                    <i class="fa-solid fa-clipboard-list"></i>
                </span>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $task->title }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Detail task, progres, dan riwayat update.
                    </p>
                </div>
            </div>
        </div>

        <a href="{{ route('tasks.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ================= MAIN GRID ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ================= DETAIL CARD ================= --}}
        @php
            $statusClasses = match($task->status) {
                'pending'  => 'bg-slate-100 text-slate-700 ring-slate-200',
                'progress' => 'bg-amber-50 text-amber-800 ring-amber-100',
                'done'     => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                default    => 'bg-slate-100 text-slate-700 ring-slate-200',
            };

            $deadlinePast = $task->deadline?->isPast() && $task->status !== 'done';
        @endphp

        <div class="lg:col-span-2 rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">
                            Informasi Task
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Ringkasan status, deadline, dan deskripsi.
                        </p>
                    </div>

                    <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                                 text-xs font-semibold ring-1 {{ $statusClasses }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            </div>

            <div class="p-6 space-y-4">

                {{-- admin only: karyawan --}}
                @if(auth()->user()->isAdmin())
                    <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50/70 ring-1 ring-slate-100 px-4 py-3">
                        <div class="text-sm text-slate-500">Karyawan</div>
                        <div class="text-sm font-semibold text-slate-900">
                            {{ $task->user->name ?? '-' }}
                        </div>
                    </div>
                @endif

                {{-- deadline --}}
                <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50/70 ring-1 ring-slate-100 px-4 py-3">
                    <div class="text-sm text-slate-500 flex items-center gap-2">
                        <i class="fa-regular fa-calendar"></i>
                        Deadline
                    </div>

                    <div class="text-sm font-semibold {{ $deadlinePast ? 'text-rose-600' : 'text-slate-900' }}">
                        {{ $task->deadline?->format('d M Y') ?? '-' }}
                    </div>
                </div>

                @if($deadlinePast)
                    <div class="rounded-2xl bg-rose-50 ring-1 ring-rose-100 px-4 py-3 text-rose-700 text-sm">
                        <div class="flex items-start gap-2">
                            <span class="mt-0.5">⚠️</span>
                            <div>
                                <div class="font-semibold">Lewat deadline</div>
                                <div class="text-rose-700/80">Segera update progres atau koordinasi dengan admin.</div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- deskripsi --}}
                <div class="rounded-2xl bg-white ring-1 ring-slate-100 px-4 py-4">
                    <div class="text-sm font-semibold text-slate-900 mb-1">Deskripsi</div>
                    @if($task->description)
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $task->description }}
                        </p>
                    @else
                        <p class="text-sm text-slate-400">
                            Tidak ada deskripsi.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= PROGRESS CARD (keep your component) ================= --}}
        @include('tasks.components.progress', [
            'progress' => $task->progress,
            'status'   => $task->status
        ])

    </div>

    {{-- ================= UPDATE PROGRESS (KARYAWAN ONLY) ================= --}}
    @if(auth()->user()->isKaryawan() && auth()->id() === $task->assigned_to)
        <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">
                            Update Progress
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Update persentase dan tambahkan catatan singkat.
                        </p>
                    </div>

                    <span class="hidden sm:inline-flex px-3 py-1.5 rounded-full text-xs font-semibold
                                 bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100">
                        Karyawan
                    </span>
                </div>
            </div>

            <div class="p-6">
                @if($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 ring-1 ring-rose-100 px-4 py-3 text-rose-700 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 ring-1 ring-emerald-100 px-4 py-3 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('tasks.progress', $task) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Progress (%) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="progress"
                                min="{{ (int) $task->progress }}"
                                max="100"
                                value="{{ (int) $task->progress }}"
                                class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm
                                       focus:border-[#970d4b] focus:ring-[#970d4b]"
                                required
                            >
                            <p class="mt-1 text-xs text-slate-500">
                                Minimal {{ (int) $task->progress }}% (tidak bisa turun).
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Catatan
                            </label>
                            <textarea
                                name="note"
                                rows="4"
                                class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm
                                       focus:border-[#970d4b] focus:ring-[#970d4b]"
                                placeholder="Hari ini ngerjain apa?"
                            >{{ old('note') }}</textarea>
                            <p class="mt-1 text-xs text-slate-500">Opsional, tapi membantu admin memantau progres.</p>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl
                                   bg-[#970d4b] px-6 py-3 text-sm font-semibold text-white
                                   shadow-sm hover:brightness-110 focus:outline-none
                                   focus:ring-2 focus:ring-offset-2 focus:ring-[#970d4b] transition"
                        >
                            <i class="fa-solid fa-rocket"></i>
                            Simpan Progress
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ================= TIMELINE ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900">
                Riwayat Progress
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Catatan update dari karyawan dan feedback admin.
            </p>
        </div>

        <div class="p-6">
            @forelse($task->logs as $log)
                <div class="relative pl-10 pb-6 last:pb-0">
                    {{-- vertical line --}}
                    <div class="absolute left-4 top-0 bottom-0 w-px bg-slate-200"></div>

                    {{-- dot --}}
                    <div class="absolute left-2.5 top-1.5 h-4 w-4 rounded-full bg-[#013673] ring-4 ring-blue-50"></div>

                    <div class="rounded-2xl bg-slate-50/70 ring-1 ring-slate-100 p-4">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                            <div class="text-sm">
                                <div class="font-semibold text-slate-900">
                                    {{ $log->user->name }}
                                    <span class="font-normal text-slate-500">update ke</span>
                                    <span class="font-extrabold text-slate-900">{{ (int) $log->progress }}%</span>
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold
                                         bg-white ring-1 ring-slate-200 text-slate-700">
                                <i class="fa-solid fa-chart-line text-slate-400"></i>
                                Progress Log
                            </span>
                        </div>

                        {{-- note karyawan --}}
                        @if($log->note)
                            <div class="mt-3 text-sm text-slate-700">
                                <div class="text-xs font-semibold text-slate-500 mb-1">Catatan</div>
                                <div class="leading-relaxed">“{{ $log->note }}”</div>
                            </div>
                        @endif

                        {{-- admin note display --}}
                        @if($log->admin_note)
                            <div class="mt-3 rounded-2xl bg-blue-50 ring-1 ring-blue-100 p-4 text-sm">
                                <div class="font-semibold text-blue-800">
                                    Catatan Admin
                                    @if($log->admin)
                                        <span class="text-xs font-normal text-blue-600">
                                            — {{ $log->admin->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-1 text-blue-900/90 leading-relaxed">
                                    {{ $log->admin_note }}
                                </div>
                            </div>
                        @endif

                        {{-- admin form --}}
 @if(auth()->user()->isAdmin())
    <form method="POST"
          action="{{ route('task-logs.admin-note', $log) }}"
          class="mt-4 space-y-3">
        @csrf
        @method('PATCH')

        {{-- Admin note --}}
        <textarea
            name="admin_note"
            rows="2"
            class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm
                   focus:border-[#013673] focus:ring-[#013673]"
            placeholder="Tambahkan catatan admin..."
            required
        >{{ old('admin_note', $log->admin_note) }}</textarea>

        {{-- Options --}}
        <div class="flex items-center justify-between flex-wrap gap-3">

            {{-- Checkbox email --}}
            <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox"
                       name="send_email"
                       value="1"
                       class="rounded border-slate-300 text-[#013673]
                              focus:ring-[#013673]">
                Kirim juga ke Email
            </label>

            {{-- Submit --}}
            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-2xl
                       bg-[#013673] px-4 py-2 text-xs font-semibold text-white
                       hover:brightness-110 transition"
            >
                <i class="fa-solid fa-paper-plane"></i>
                Kirim Catatan
            </button>
        </div>
    </form>
@endif

                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-slate-50 ring-1 ring-slate-100 p-6 text-center text-sm text-slate-500">
                    Belum ada riwayat progress.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
