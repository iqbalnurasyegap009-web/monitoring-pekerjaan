<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIM-K | Akbid Isma Husada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="scroll-smooth min-h-screen text-white overflow-x-hidden"
      style="background: radial-gradient(1200px 700px at 20% 10%, rgba(255,255,255,.10), transparent 60%),
                         radial-gradient(1000px 600px at 80% 90%, rgba(255,255,255,.08), transparent 55%),
                         linear-gradient(135deg, #012b5a 0%, #013673 45%, #011d3f 100%);">

<!-- ================= NAVBAR ================= -->
<header class="sticky top-0 z-50 backdrop-blur-xl bg-white/10 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">

        <!-- Brand -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/95 ring-1 ring-black/10 shadow-sm
                        flex items-center justify-center">
                <img src="{{ asset('build/assets/logoAkbid.png') }}"
                     class="h-8 w-8 object-contain"
                     alt="Logo Akbid">
            </div>
            <span class="font-semibold tracking-wide text-white/95">
                SIM-K Akbid Isma Husada
            </span>
        </div>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex items-center gap-8 text-sm text-white/80">
            <a href="#beranda" class="hover:text-white transition">Beranda</a>
            <a href="#fitur" class="hover:text-white transition">Fitur</a>
            <a href="#bantuan" class="hover:text-white transition">Bantuan</a>
        </nav>

        <!-- Right -->
        <div class="hidden md:flex items-center gap-3">
            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-xl border border-white/25 text-white/90
                          hover:bg-white/10 transition">
                    Registrasi
                </a>
            @endif

            <a href="{{ route('login') }}"
               class="px-5 py-2.5 rounded-xl bg-[#970d4b] text-white font-semibold
                      shadow-lg shadow-[#970d4b]/25 hover:brightness-110 transition">
                Login
            </a>
        </div>

        <!-- Mobile Menu -->
        <details class="md:hidden relative">
            <summary class="list-none cursor-pointer px-3 py-2 rounded-lg bg-white/15 border border-white/10">
                ☰
            </summary>
            <div class="absolute right-0 mt-3 w-48 rounded-2xl bg-white/95 text-slate-800
                        shadow-xl ring-1 ring-black/5 p-3 space-y-2">
                <a href="#beranda" class="block hover:text-[#970d4b]">Beranda</a>
                <a href="#fitur" class="block hover:text-[#970d4b]">Fitur</a>
                <a href="#bantuan" class="block hover:text-[#970d4b]">Bantuan</a>
                <hr class="border-slate-200">
                <a href="{{ route('login') }}" class="block font-semibold text-[#970d4b]">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="block font-semibold text-slate-700">Registrasi</a>
                @endif
            </div>
        </details>

    </div>
</header>

<!-- ================= HERO ================= -->
<main id="beranda" class="max-w-7xl mx-auto px-4 sm:px-6 py-20">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

        <!-- LEFT -->
        <section>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full
                         bg-white/10 border border-white/10 text-xs text-white/85 mb-5">
                <span class="h-2 w-2 rounded-full bg-[#970d4b]"></span>
                Sistem Informasi Manajemen Kegiatan
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-6">
                Solusi Cerdas<br>
                Manajemen Kegiatan Kampus
            </h1>

            <p class="text-white/85 leading-relaxed mb-8 max-w-xl">
                SIM-K membantu pengelolaan tugas, aktivitas, dan monitoring kinerja
                civitas akademika secara modern, rapi, dan terstruktur.
            </p>

            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-white/90 mb-10">
                <li class="flex items-center gap-2">
                    <span class="text-[#970d4b] font-bold">●</span> Manajemen terpusat
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#970d4b] font-bold">●</span> Monitoring real-time
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#970d4b] font-bold">●</span> Dokumentasi rapi
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-[#970d4b] font-bold">●</span> Akses aman
                </li>
            </ul>

            <!-- CTA -->
            <div class="flex gap-4 flex-wrap">
                <a href="{{ route('login') }}"
                   class="px-7 py-3 rounded-2xl bg-[#970d4b] text-white font-semibold
                          shadow-lg shadow-[#970d4b]/25 hover:brightness-110 transition">
                    Mulai Sekarang
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="px-7 py-3 rounded-2xl border border-white/25 text-white/90
                              hover:bg-white/10 transition">
                        Registrasi
                    </a>
                @endif
            </div>
        </section>

        <!-- RIGHT (Glass Card) -->
        <section>
            <div class="bg-white/90 backdrop-blur-xl rounded-3xl
                        shadow-[0_30px_90px_-25px_rgba(0,0,0,0.45)]
                        ring-1 ring-black/5 p-7 text-slate-900">

                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-semibold text-lg">Ringkasan Sistem</h3>
                    <span class="text-xs px-2.5 py-1 rounded-full bg-slate-900/5 text-slate-700">
                        Preview
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="rounded-2xl p-4 bg-slate-50 ring-1 ring-black/5">
                        <p class="text-slate-500">Total Kegiatan</p>
                        <p class="text-xl font-bold">128</p>
                    </div>
                    <div class="rounded-2xl p-4 bg-slate-50 ring-1 ring-black/5">
                        <p class="text-slate-500">Tugas Aktif</p>
                        <p class="text-xl font-bold">42</p>
                    </div>
                    <div class="rounded-2xl p-4 bg-slate-50 ring-1 ring-black/5">
                        <p class="text-slate-500">Kinerja</p>
                        <p class="text-xl font-bold">Baik</p>
                    </div>
                    <div class="rounded-2xl p-4 bg-slate-50 ring-1 ring-black/5">
                        <p class="text-slate-500">Status Sistem</p>
                        <p class="text-xl font-bold text-[#970d4b]">Aman</p>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="h-1.5 w-full rounded-full bg-slate-200 overflow-hidden">
                        <div class="h-full w-[72%] bg-[#970d4b] rounded-full"></div>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">
                        Stabilitas sistem: <span class="font-semibold text-slate-700">72%</span>
                    </p>
                </div>

            </div>
        </section>

    </div>
</main>

<!-- ================= FITUR ================= -->
<section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 py-24">

    <div class="text-center mb-14">
        <h2 class="text-2xl sm:text-3xl font-bold">Fitur Unggulan SIM-K</h2>
        <p class="text-white/75 mt-2">Dirancang khusus untuk kebutuhan kampus</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition">
            <div class="h-10 w-10 rounded-xl bg-[#970d4b]/20 border border-[#970d4b]/30
                        flex items-center justify-center mb-4">
                <span class="text-[#970d4b] font-bold">✓</span>
            </div>
            <h3 class="font-semibold mb-2">Manajemen Task</h3>
            <p class="text-sm text-white/75">Pengelolaan tugas terstruktur & terdokumentasi.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition">
            <div class="h-10 w-10 rounded-xl bg-[#970d4b]/20 border border-[#970d4b]/30
                        flex items-center justify-center mb-4">
                <span class="text-[#970d4b] font-bold">⌁</span>
            </div>
            <h3 class="font-semibold mb-2">Monitoring</h3>
            <p class="text-sm text-white/75">Pantau progres kerja secara real-time.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition">
            <div class="h-10 w-10 rounded-xl bg-[#970d4b]/20 border border-[#970d4b]/30
                        flex items-center justify-center mb-4">
                <span class="text-[#970d4b] font-bold">⟳</span>
            </div>
            <h3 class="font-semibold mb-2">Task Rutin</h3>
            <p class="text-sm text-white/75">Aktivitas harian tercatat otomatis.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition">
            <div class="h-10 w-10 rounded-xl bg-[#970d4b]/20 border border-[#970d4b]/30
                        flex items-center justify-center mb-4">
                <span class="text-[#970d4b] font-bold">⛨</span>
            </div>
            <h3 class="font-semibold mb-2">Keamanan</h3>
            <p class="text-sm text-white/75">Akses sistem aman & terkontrol.</p>
        </div>

    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer id="bantuan" class="pb-8 text-center text-xs text-white/60 px-4 space-y-1">
    <div>
        © {{ date('Y') }} Akademi Kebidanan Isma Husada Cirebon · Sistem Informasi Manajemen Kegiatan
    </div>
    <div class="text-white/50">
        Created by <span class="font-medium text-white/70">Iqbal Nur Asyegap</span>
    </div>
</footer>

</body>
</html>
