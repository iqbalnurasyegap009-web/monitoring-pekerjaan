@extends('layouts.app')

@section('title', 'Task Rutin')

@section('content')
@php $user = auth()->user(); @endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Task Rutin Karyawan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Checklist harian yang harus dilakukan oleh karyawan
            </p>
        </div>

        {{-- Admin only --}}
        @if($user->isAdmin())
            <a href="{{ route('routine-tasks.create') }}"
               class="inline-flex items-center gap-2 rounded-2xl
                      bg-[#970d4b] px-4 py-2.5 text-sm font-semibold text-white
                      shadow-sm ring-1 ring-black/5 hover:brightness-110 transition">
                <i class="fa-solid fa-plus"></i>
                Tambah Task Rutin
            </a>
        @endif
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="rounded-3xl bg-white ring-1 ring-black/5 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Judul</th>
                        <th class="px-6 py-4 text-left font-semibold">Karyawan</th>
                        <th class="px-6 py-4 text-center font-semibold">Status</th>
                        <th class="px-6 py-4 text-center font-semibold">Dibuat Oleh</th>
                        <th class="px-6 py-4 text-center font-semibold w-[180px]">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($routineTasks as $task)
                        @php
                            $statusBadge = $task->is_active
                                ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
                                : 'bg-slate-100 text-slate-600 ring-slate-200';
                        @endphp

                        <tr class="hover:bg-slate-50/70 transition">
                            {{-- Judul --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">
                                    {{ $task->title }}
                                </div>
                                @if($task->description)
                                    <div class="text-xs text-slate-500 mt-1 line-clamp-1">
                                        {{ $task->description }}
                                    </div>
                                @endif
                            </td>

                            {{-- Karyawan --}}
                            <td class="px-6 py-4 text-slate-700">
                                {{ $task->user->name ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center
                                             px-3 py-1.5 rounded-full text-xs font-semibold ring-1
                                             {{ $statusBadge }}">
                                    {{ $task->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            {{-- Creator --}}
                            <td class="px-6 py-4 text-center text-xs text-slate-500">
                                {{ optional($task->creator)->name ?? '-' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-center">
                                @if($user->isAdmin())
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('routine-tasks.edit', $task->id) }}"
                                           class="inline-flex items-center gap-2 rounded-2xl
                                                  bg-white px-3 py-2 text-xs font-semibold text-blue-700
                                                  ring-1 ring-blue-100 hover:bg-blue-50 transition">
                                            <i class="fa-solid fa-pen text-[11px]"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('routine-tasks.destroy', $task->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus task rutin ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-2xl
                                                       bg-white px-3 py-2 text-xs font-semibold text-rose-700
                                                       ring-1 ring-rose-100 hover:bg-rose-50 transition">
                                                <i class="fa-solid fa-trash text-[11px]"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="inline-flex flex-col items-center gap-2">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-50 ring-1 ring-black/5 flex items-center justify-center text-slate-400">
                                        <i class="fa-solid fa-repeat"></i>
                                    </div>
                                    <div class="text-slate-400 text-sm font-semibold">
                                        Belum ada task rutin
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        @if($user->isAdmin())
                                            Tambahkan task rutin untuk mulai checklist harian.
                                        @else
                                            Task rutin akan muncul jika admin sudah menambahkan untuk kamu.
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
