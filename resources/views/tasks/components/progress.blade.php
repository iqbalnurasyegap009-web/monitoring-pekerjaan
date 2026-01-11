@php
    $statusKey = strtolower($status ?? 'pending');

    $statusBadge = match($statusKey) {
        'done'     => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'progress' => 'bg-amber-50 text-amber-800 ring-amber-100',
        default    => 'bg-slate-100 text-slate-700 ring-slate-200',
    };

    $barClass = ((int) $progress >= 100)
        ? 'bg-emerald-500'
        : 'bg-[#013673]';

    $progressInt = max(0, min(100, (int) $progress));
@endphp

<div class="rounded-3xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="h-10 w-10 rounded-2xl bg-slate-50 ring-1 ring-slate-100
                             flex items-center justify-center text-slate-500">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-slate-900">
                        Progress Task
                    </h2>
                    <p class="text-xs text-slate-500">
                        Ringkasan progres & status saat ini
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-full
                         text-xs font-semibold ring-1 {{ $statusBadge }}">
                {{ ucfirst($statusKey) }}
            </span>
        </div>
    </div>

    <div class="p-6">
        <div class="flex items-end justify-between">
            <div class="text-sm text-slate-500">Persentase</div>
            <div class="text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $progressInt }}%
            </div>
        </div>

        <div class="mt-3">
            <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                <div
                    class="h-full rounded-full transition-all duration-500 {{ $barClass }}"
                    style="width: {{ $progressInt }}%">
                </div>
            </div>

            <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $progressInt }}% selesai</span>

                @if($progressInt >= 100)
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <i class="fa-solid fa-circle-check"></i> Selesai
                    </span>
                @elseif($progressInt > 0)
                    <span class="inline-flex items-center gap-1 font-semibold text-[#013673]">
                        <i class="fa-solid fa-spinner"></i> Berjalan
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 font-semibold text-slate-600">
                        <i class="fa-regular fa-clock"></i> Belum mulai
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
