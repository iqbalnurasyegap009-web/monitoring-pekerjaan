@extends('layouts.app')

@section('title', 'Edit Task Rutin')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Edit Task Rutin
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui judul, deskripsi, karyawan, atau status aktif.
            </p>
        </div>

        <a href="{{ route('routine-tasks.index') }}"
           class="inline-flex items-center gap-2 rounded-2xl bg-white ring-1 ring-black/5 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            <i class="fa-solid fa-arrow-left text-slate-400"></i>
            Kembali
        </a>
    </div>

    {{-- CARD --}}
    <div class="rounded-3xl bg-white ring-1 ring-black/5 shadow-sm overflow-hidden">

        {{-- INFO --}}
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                    <i class="fa-solid fa-circle-info"></i>
                </span>
                <div>
                    <div class="font-semibold text-slate-900">Catatan</div>
                    <ul class="mt-1 text-sm text-slate-600 list-disc ml-5 space-y-1">
                        <li>Menonaktifkan task akan membuat task <span class="font-semibold">tidak muncul</span> di sisi karyawan.</li>
                        <li>Riwayat checklist harian <span class="font-semibold">tidak akan dihapus</span>.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="mx-6 mt-6 rounded-3xl bg-rose-50 text-rose-800 ring-1 ring-rose-100 px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5">⚠️</span>
                    <div>
                        <div class="text-sm font-semibold mb-1">Terjadi kesalahan:</div>
                        <ul class="list-disc ml-5 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- FORM --}}
        <form method="POST" action="{{ route('routine-tasks.update', $routineTask->id) }}" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- JUDUL --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">
                    Judul Task Rutin <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $routineTask->title) }}"
                       required
                       class="w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm
                              focus:border-blue-500 focus:ring-blue-500">
                <p class="mt-1 text-xs text-slate-500">Ubah judul bila ada penyesuaian nama pekerjaan.</p>
            </div>

            {{-- DESKRIPSI --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">
                    Deskripsi (Opsional)
                </label>
                <textarea name="description"
                          rows="4"
                          class="w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm
                                 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $routineTask->description) }}</textarea>
                <p class="mt-1 text-xs text-slate-500">Boleh kosong jika tidak diperlukan.</p>
            </div>

            {{-- KARYAWAN --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">
                    Karyawan <span class="text-rose-600">*</span>
                </label>
                <select name="user_id"
                        required
                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm
                               focus:border-blue-500 focus:ring-blue-500">
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            @selected(old('user_id', $routineTask->user_id) == $employee->id)>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Memindahkan task rutin ini ke karyawan lain (jika diperlukan).</p>
            </div>

            {{-- STATUS --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">
                    Status Task
                </label>

                @php
                    $activeVal = old('is_active', (int) $routineTask->is_active);
                @endphp

                <select name="is_active"
                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm
                               focus:border-blue-500 focus:ring-blue-500">
                    <option value="1" @selected((string)$activeVal === '1')>Aktif</option>
                    <option value="0" @selected((string)$activeVal === '0')>Nonaktif</option>
                </select>

                <p class="mt-1 text-xs text-slate-500">
                    Jika Nonaktif, task tidak tampil di checklist harian karyawan.
                </p>
            </div>

            {{-- ACTIONS --}}
            <div class="pt-2 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('routine-tasks.index') }}"
                   class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#970d4b] px-6 py-2.5 text-sm font-semibold text-white
                               shadow-sm ring-1 ring-black/5 hover:brightness-110 transition">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
