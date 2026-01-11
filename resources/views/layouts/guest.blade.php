<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIMK Akbid Isma Husada') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800 overflow-x-hidden">

    {{-- Background --}}
    <div class="relative min-h-[100svh] overflow-hidden
                bg-gradient-to-br from-[#012b5a] via-[#013673] to-[#011d3d]">

        {{-- Ambient Glow --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-48 -right-48 w-[36rem] h-[36rem]
                        rounded-full bg-white/10 blur-[140px]"></div>
            <div class="absolute -bottom-48 -left-48 w-[36rem] h-[36rem]
                        rounded-full bg-white/10 blur-[140px]"></div>
        </div>

        {{-- Minimal Decorative Shapes --}}
        <div class="pointer-events-none absolute inset-0 hidden lg:block">
            <div class="absolute left-16 top-24 w-36 h-24
                        rounded-xl bg-white/10 ring-1 ring-white/15"></div>

            <div class="absolute right-20 bottom-32 w-28 h-40
                        rounded-2xl bg-[#970d4b]/80 ring-1 ring-white/15
                        relative overflow-hidden">
                <div class="absolute inset-0
                            bg-[radial-gradient(rgba(255,255,255,0.9)_1.5px,transparent_1.5px)]
                            [background-size:14px_14px] opacity-40"></div>
            </div>
        </div>

        {{-- Content --}}
        <main class="relative min-h-[100svh]
                     flex items-center justify-center
                     px-4 py-10 sm:px-6">

            <div class="w-full max-w-[420px] sm:max-w-md md:max-w-lg">

                {{-- Card Wrapper (Glass Effect) --}}
                <div class="relative backdrop-blur-xl">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <div class="mt-10 text-center text-xs text-white/50">
                    © {{ date('Y') }}
                    <span class="font-medium text-white/70">
                        {{ config('app.name', 'SIMK Akbid Isma Husada') }}
                    </span>
                    ·
                    <span class="hover:text-white cursor-pointer transition">
                        Privacy Policy
                    </span>
                </div>

            </div>
        </main>

    </div>

</body>
</html>
