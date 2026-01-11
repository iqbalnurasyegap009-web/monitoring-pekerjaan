@extends('layouts.app')

@section('title', 'Tambah Task')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Tambah Task Baru
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Isi informasi task dengan lengkap agar mudah dimonitor
            </p>
        </div>

        <a href="{{ route('tasks.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ================= CARD ================= --}}
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="h-10 w-10 rounded-2xl bg-slate-50 ring-1 ring-slate-100 flex items-center justify-center text-slate-500">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                    <div>
                        <p class="font-extrabold text-slate-900">Form Task</p>
                        <p class="text-xs text-slate-500">Tambah task untuk karyawan</p>
                    </div>
                </div>

                <span class="hidden sm:inline-flex px-3 py-1.5 rounded-full text-xs font-semibold
                             bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100">
                    Task Tambahan
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-7">

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 ring-1 ring-rose-100 px-4 py-3 text-rose-700">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 text-rose-600">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </span>
                        <div>
                            <p class="font-semibold">Ada data yang belum benar:</p>
                            <ul class="mt-2 list-disc ml-5 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-5">
                @csrf

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Judul Task <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Rekap laporan kegiatan mingguan"
                           class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm sm:text-base
                                  focus:border-[#970d4b] focus:ring-[#970d4b]"
                           required>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Deskripsi
                    </label>
                    <textarea name="description"
                              rows="4"
                              placeholder="Tambahkan detail task agar jelas..."
                              class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm sm:text-base
                                     focus:border-[#970d4b] focus:ring-[#970d4b]">{{ old('description') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Opsional, tapi disarankan.</p>
                </div>

            {{-- Prioritas + Preview Badge --}}
            <div x-data="{ priority: '{{ old('priority', 'medium') }}' }" class="space-y-2">
                <div class="flex items-center justify-between gap-3">
                    <label for="priority" class="block text-sm font-semibold text-slate-700">
                        Prioritas
                    </label>

                    {{-- Preview Badge --}}
                    <span
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold ring-1 transition"
                        :class="{
                            'bg-emerald-50 text-emerald-700 ring-emerald-100': priority === 'low',
                            'bg-amber-50 text-amber-800 ring-amber-100': priority === 'medium',
                            'bg-rose-50 text-rose-700 ring-rose-100': priority === 'high'
                        }"
                    >
                        <span
                            class="h-2 w-2 rounded-full"
                            :class="{
                                'bg-emerald-500': priority === 'low',
                                'bg-amber-500': priority === 'medium',
                                'bg-rose-500': priority === 'high'
                            }"
                        ></span>

                        <span x-text="priority.charAt(0).toUpperCase() + priority.slice(1)"></span>
                    </span>
                </div>

                <select
                    id="priority"
                    name="priority"
                    x-model="priority"
                    class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm sm:text-base
                        focus:border-[#970d4b] focus:ring-[#970d4b]"
                >
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>

                <p class="text-xs text-slate-500">
                    <span x-show="priority === 'low'">Cocok untuk tugas ringan.</span>
                    <span x-show="priority === 'medium'">Prioritas normal untuk tugas harian.</span>
                    <span x-show="priority === 'high'">Butuh perhatian lebih cepat.</span>
                </p>
            </div>

                {{-- Tanggal --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               name="start_date"
                               value="{{ old('start_date', now()->toDateString()) }}"
                               class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm sm:text-base
                                      focus:border-[#970d4b] focus:ring-[#970d4b]"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Deadline <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               name="deadline"
                               value="{{ old('deadline') }}"
                               class="w-full rounded-2xl border-slate-200 bg-slate-50/70 px-4 py-3 text-sm sm:text-base
                                      focus:border-[#970d4b] focus:ring-[#970d4b]"
                               required>
                        <p class="mt-1 text-xs text-slate-500">Pilih tanggal selesai yang realistis.</p>
                    </div>
                </div>

                {{-- Action --}}
                <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a href="{{ route('tasks.index') }}"
                       class="inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold
                              text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl
                                   bg-[#970d4b] px-6 py-3 text-sm font-semibold text-white
                                   shadow-sm hover:brightness-110 focus:outline-none
                                   focus:ring-2 focus:ring-offset-2 focus:ring-[#970d4b] transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Task
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
