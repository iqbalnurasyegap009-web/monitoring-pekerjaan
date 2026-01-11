<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIM-K')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#013673">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- PWA iOS support (opsional tapi disarankan) --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="SIM-K">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

     <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">


    {{-- Vite (Tailwind + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- NOTE:
 - Desktop: sidebar fixed, konten kanan scroll (main)
 - Mobile: body normal scroll
 - Hindari double scroll: overflow-hidden hanya di desktop
--}}
<body class="min-h-screen text-slate-800 bg-slate-100 md:overflow-hidden">

<div class="min-h-screen" x-data="{ openMobile: false }">

    {{-- ================= TOP BAR (Mobile) ================= --}}
    <header class="sticky top-0 z-50 md:hidden">
        <div class="bg-gradient-to-br from-[#012b5a] via-[#013673] to-[#01224a] text-white">
            <div class="px-4 py-4 flex items-center justify-between">

                {{-- Brand --}}
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-white/10 ring-1 ring-white/15 flex items-center justify-center">
                        <img src="{{ asset('build/assets/logoAkbid.png') }}" class="h-7 w-7 object-contain" alt="Logo">
                    </div>
                    <div class="leading-tight">
                        <div class="font-extrabold tracking-tight">SIM-K</div>
                        <div class="text-xs text-white/70">Akbid Isma Husada Cirebon</div>
                    </div>
                </div>

                {{-- Button --}}
                <button type="button"
                        @click="openMobile = true"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-white/10 ring-1 ring-white/15">
                    <i class="fa-solid fa-bars"></i>
                    <span class="text-sm font-semibold">Menu</span>
                </button>

            </div>
        </div>
    </header>

    {{-- ================= MOBILE DRAWER (Overlay) ================= --}}
    <div x-cloak x-show="openMobile" class="fixed inset-0 z-[60] md:hidden">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/40" @click="openMobile = false"></div>

        {{-- Panel --}}
        <div class="absolute right-0 top-0 h-full w-[88vw] max-w-sm bg-white shadow-2xl">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="text-sm">
                    <div class="text-slate-500">Halo,</div>
                    <div class="font-bold text-slate-900">{{ auth()->user()->name }}</div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                        {{ auth()->user()->role }}
                    </span>
                    <button type="button"
                            @click="openMobile = false"
                            class="h-9 w-9 rounded-xl bg-slate-100 hover:bg-slate-200 transition flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-slate-700"></i>
                    </button>
                </div>
            </div>

            <nav class="p-3 text-sm space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-slate-50
                          {{ request()->routeIs('dashboard') ? 'bg-slate-50 font-semibold text-slate-900' : 'text-slate-700' }}">
                    <i class="fa-solid fa-house text-slate-500"></i>
                    Dashboard
                </a>

                <a href="{{ route('tasks.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-2xl hover:bg-slate-50
                          {{ request()->routeIs('tasks.*') ? 'bg-slate-50 font-semibold text-slate-900' : 'text-slate-700' }}">

                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-list-check text-slate-500"></i>
                        Task
                    </span>

                    @if(($todayTasksCount ?? 0) > 0)
                        <span title="Task hari ini"
                              class="inline-flex items-center justify-center min-w-[28px] h-6 px-2
                                     rounded-full text-xs font-extrabold
                                     bg-[#970d4b] text-white ring-1 ring-black/5">
                            {{ $todayTasksCount }}
                        </span>
                    @endif
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="px-4 pt-4 pb-2 text-xs uppercase tracking-wider text-slate-400">
                        Admin Area
                    </div>

                    <a href="{{ route('routine-tasks.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-indigo-50 text-indigo-700">
                        <i class="fa-solid fa-repeat"></i>
                        Task Rutin
                    </a>

                    <a href="{{ route('rekap-tasks.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-indigo-50 text-indigo-700">
                        <i class="fa-solid fa-chart-column"></i>
                        Rekap Task
                    </a>
                @endif

                <div class="mt-3 border-t border-slate-100 pt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-red-600 hover:bg-red-50">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </div>

    {{-- ================= DESKTOP LAYOUT ================= --}}
    {{-- Kunci scroll desktop: wrapper kanan harus h-screen + min-h-0 --}}
    <div class="min-h-screen md:h-screen">

        {{-- ================= SIDEBAR (Desktop) ================= --}}
        <aside class="hidden md:flex fixed inset-y-0 left-0 w-72 flex-col
                      bg-gradient-to-b from-[#012b5a] via-[#013673] to-[#01224a]
                      text-white z-40">

            {{-- Brand --}}
            <div class="px-6 py-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-white/10 ring-1 ring-white/15 flex items-center justify-center">
                        <img src="{{ asset('build/assets/logoAkbid.png') }}" class="h-8 w-8 object-contain" alt="Logo">
                    </div>
                    <div class="leading-tight">
                        <h1 class="font-extrabold tracking-tight text-lg">SIM-K</h1>
                        <p class="text-xs text-white/70">Akbid Isma Husada</p>
                    </div>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl transition hover:bg-white/10
                          {{ request()->routeIs('dashboard') ? 'bg-white/10 ring-1 ring-white/15 font-semibold' : 'text-white/90' }}">
                    <i class="fa-solid fa-house text-white/70"></i>
                    Dashboard
                </a>

                <a href="{{ route('tasks.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-2xl transition hover:bg-white/10
                          {{ request()->routeIs('tasks.*') ? 'bg-white/10 ring-1 ring-white/15 font-semibold' : 'text-white/90' }}">

                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-list-check text-white/70"></i>
                        Task
                    </span>

                    @if(($todayTasksCount ?? 0) > 0)
                        <span title="Task hari ini"
                              class="inline-flex items-center justify-center min-w-[28px] h-6 px-2
                                     rounded-full text-xs font-extrabold
                                     bg-[#970d4b] text-white ring-1 ring-white/15">
                            {{ $todayTasksCount }}
                        </span>
                    @endif
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="pt-6 pb-2 px-2 text-xs uppercase tracking-wider text-white/50">
                        Admin Area
                    </div>

                    <a href="{{ route('routine-tasks.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl transition hover:bg-white/10 text-white/90">
                        <i class="fa-solid fa-repeat text-white/70"></i>
                        Task Rutin
                    </a>

                    <a href="{{ route('rekap-tasks.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl transition hover:bg-white/10 text-white/90">
                        <i class="fa-solid fa-chart-column text-white/70"></i>
                        Rekap Task
                    </a>
                @endif
            </nav>

            {{-- User + Logout --}}
            <div class="px-4 py-4 border-t border-white/10">
                <div class="rounded-3xl bg-white/10 ring-1 ring-white/15 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-sm">
                            <div class="text-white/70">Halo,</div>
                            <div class="font-bold">{{ auth()->user()->name }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white/15 ring-1 ring-white/15 text-white">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl
                                       bg-[#970d4b] hover:brightness-110 transition font-semibold text-sm">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ================= MAIN (geser kanan saat desktop) ================= --}}
        <div class="md:pl-72 min-h-screen md:h-screen md:flex md:flex-col">

            {{-- Desktop Navbar --}}
            <header class="hidden md:flex items-center justify-between px-6 py-5 bg-white border-b sticky top-0 z-30">
                <div>
                    <div class="text-sm text-slate-500">Selamat datang</div>
                    <div class="text-lg font-extrabold tracking-tight text-slate-900">
                        {{ auth()->user()->name }}
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            {{-- CONTENT --}}
            {{-- KUNCI: min-h-0 supaya overflow-y-auto berfungsi di flex parent --}}
            <main class="flex-1 min-h-0 p-4 sm:p-6 lg:p-8 overflow-visible md:overflow-y-auto">

                {{-- Flash message --}}
                @if(session('success'))
                    <div class="mb-6 rounded-3xl bg-emerald-50 text-emerald-800 ring-1 ring-emerald-100 px-5 py-4">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">✅</span>
                            <div class="text-sm font-semibold">{{ session('success') }}</div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-3xl bg-rose-50 text-rose-800 ring-1 ring-rose-100 px-5 py-4">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">⚠️</span>
                            <div>
                                <div class="text-sm font-semibold mb-1">Terjadi kesalahan:</div>
                                <ul class="list-disc ml-5 text-sm space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>
</div>

<script>
(async () => {
  if (!('serviceWorker' in navigator)) return;

  // Register SW
  const reg = await navigator.serviceWorker.register('/sw.js');

  // Minta izin notifikasi (boleh kamu pindah jadi tombol "Aktifkan Notifikasi" di UI)
  if (Notification.permission === 'default') {
    await Notification.requestPermission();
  }

  // Kalau user tidak mengizinkan, stop
  if (Notification.permission !== 'granted') return;

  /**
   * NOTE:
   * Token push sebenarnya akan kita ambil dari provider push (Firebase / WebPush VAPID).
   * Untuk sekarang kita siapkan endpoint simpan token, dan di step berikutnya tokennya kita isi beneran.
   */
})();
</script>


</body>
</html>
