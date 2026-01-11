@extends('layouts.app')

@section('title', 'Rekap Task')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-8">
    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
        Rekap Task
    </h1>
    <p class="mt-1 text-sm text-slate-500">
        Rekap aktivitas berdasarkan jenis, karyawan, dan periode
    </p>
</div>

{{-- ================= FILTER & EXPORT ================= --}}
<div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6 mb-8">

    <form method="GET"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 items-end">

        {{-- Jenis Rekap --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Jenis Rekap</label>
            <select name="jenis" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua</option>
                <option value="task" @selected(request('jenis')=='task')>Task Tambahan</option>
                <option value="routine" @selected(request('jenis')=='routine')>Task Rutin</option>
            </select>
        </div>

        {{-- Karyawan --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Karyawan</label>
            <select name="user" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected(request('user')==$u->id)>
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status Task</label>
            <select name="status" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua</option>
                <option value="done" @selected(request('status')=='done')>Selesai</option>
                <option value="progress" @selected(request('status')=='progress')>Berjalan</option>
            </select>
        </div>

        {{-- Bulan --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Bulan</label>
            <select name="month" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua</option>
                @for($m=1; $m<=12; $m++)
                    <option value="{{ $m }}" @selected(request('month')==$m)>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- Tahun --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tahun</label>
            <select name="year" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua</option>
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" @selected(request('year')==$y)>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- Range tanggal --}}
        <div>
            <label class="block text-xs text-slate-500 mb-1">Dari</label>
            <input type="date" name="from"
                   value="{{ request('from') }}"
                   class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
        </div>

        <div>
            <label class="block text-xs text-slate-500 mb-1">Sampai</label>
            <input type="date" name="to"
                   value="{{ request('to') }}"
                   class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm">
        </div>

        {{-- Action --}}
        <div class="flex gap-2 col-span-full justify-between mt-2">

            <button
                class="px-5 py-2.5 rounded-2xl bg-blue-600 text-white text-sm font-semibold
                       hover:bg-blue-700 transition">
                Terapkan
            </button>

            <div class="flex gap-2">
                <a href="{{ route('rekap-tasks.export.excel', request()->query()) }}"
                   class="px-5 py-2.5 rounded-2xl bg-emerald-600 text-white text-sm font-semibold
                          hover:bg-emerald-700 transition">
                    Export Excel
                </a>

                <a href="{{ route('rekap-tasks.export.pdf', request()->query()) }}"
                   class="px-5 py-2.5 rounded-2xl bg-rose-600 text-white text-sm font-semibold
                          hover:bg-rose-700 transition">
                    Export PDF
                </a>
            </div>

        </div>

    </form>
</div>

{{-- ================= INFO ROUTINE ================= --}}
@if(request('jenis') === 'routine')
    <div class="mb-6 text-sm text-slate-500">
        Rekap <b>Task Rutin</b> ditampilkan melalui hasil export.
    </div>
@endif

{{-- ================= TABLE TASK TAMBAHAN ================= --}}
@if(!request('jenis') || request('jenis') === 'task')
<div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 p-6">

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b text-slate-500">
                <tr>
                    <th class="text-left py-3">Judul</th>
                    <th class="py-3">Karyawan</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Tanggal</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($tasks as $task)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 font-semibold text-slate-900">
                            {{ $task->title }}
                        </td>

                        <td class="py-4">
                            {{ $task->user->name }}
                        </td>

                        <td class="py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                @if($task->status === 'done') bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100
                                @elseif($task->status === 'progress') bg-blue-50 text-blue-700 ring-1 ring-blue-100
                                @else bg-slate-100 text-slate-700 ring-1 ring-slate-200
                                @endif">
                                {{ ucfirst($task->status) }}
                            </span>
                        </td>

                        <td class="py-4 text-slate-600">
                            {{ $task->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400">
                            Tidak ada data sesuai filter
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $tasks->links() }}
    </div>

</div>
@endif

@endsection
