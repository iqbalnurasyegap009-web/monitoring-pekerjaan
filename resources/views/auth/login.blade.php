<x-guest-layout>
    <div class="relative bg-white/90 backdrop-blur-xl
                rounded-[28px] sm:rounded-[32px]
                shadow-[0_30px_90px_-25px_rgba(0,0,0,0.35)]
                ring-1 ring-black/5
                px-5 py-7 sm:px-8 sm:py-9 md:px-10 md:py-10">

        {{-- subtle glass highlight --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 rounded-t-[28px] sm:rounded-t-[32px]
                    bg-gradient-to-b from-white/60 to-transparent"></div>

        {{-- Header + Logo --}}
        <div class="relative text-center">
            <div class="flex justify-center mb-5">
                <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl bg-white
                            shadow-[0_12px_30px_-18px_rgba(0,0,0,0.35)]
                            ring-1 ring-black/10
                            flex items-center justify-center">
                    <img
                        src="{{ asset('build/assets/logoAkbid.png') }}"
                        alt="Logo Akbid Isma Husada"
                        class="h-10 sm:h-12 object-contain"
                    >
                </div>
            </div>

            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">
                SIM-K Login
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Silahkan masukkan detail akunmu
            </p>
        </div>

        <x-auth-session-status class="mb-4 mt-6" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
            @csrf

            {{-- Email --}}
            <div class="space-y-1">
                <x-input-label for="email" value="Email" class="sr-only" />

                <div class="relative group">
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                        </svg>
                    </span>

                    <x-text-input
                        id="email"
                        name="email"
                        type="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Email"
                        class="block w-full rounded-2xl border-slate-200 bg-slate-50/70
                               pl-12 pr-4 py-3 text-sm sm:text-base
                               transition
                               hover:bg-slate-50
                               focus:border-[#970d4b] focus:ring-[#970d4b]/30"
                    />
                </div>

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div x-data="{ show: false }" class="space-y-1">
                <x-input-label for="password" value="Password" class="sr-only" />

                <div class="relative group">
                    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5.5 20a6.5 6.5 0 0113 0"/>
                        </svg>
                    </span>

                    <input
                        :type="show ? 'text' : 'password'"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Kata Sandi"
                        class="block w-full rounded-2xl border-slate-200 bg-slate-50/70
                               pl-12 pr-12 py-3 text-sm sm:text-base
                               transition
                               hover:bg-slate-50
                               focus:border-[#970d4b] focus:ring-[#970d4b]/30"
                    />

                    {{-- Toggle Button --}}
                    <button type="button"
                            @click="show = !show"
                            class="absolute inset-y-0 right-3 my-auto h-9 w-9
                                   rounded-xl grid place-items-center
                                   text-slate-500 hover:text-slate-700
                                   hover:bg-slate-100/70
                                   transition focus:outline-none">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                     -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                        <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
                                     a9.956 9.956 0 012.042-3.368M6.223 6.223
                                     A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7
                                     a9.956 9.956 0 01-4.043 5.132M15 12a3 3 0 00-3-3L3 3" />
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember + Forgot --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 select-none">
                    <input id="remember_me" type="checkbox"
                           class="rounded border-slate-300 text-[#970d4b] focus:ring-[#970d4b]"
                           name="remember">
                    Ingatkan Saya
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm font-semibold text-[#970d4b] hover:underline">
                        Lupa Password?
                    </a>
                @endif
            </div>

            {{-- Primary Button --}}
            <button type="submit"
                    class="mt-2 w-full rounded-2xl bg-[#970d4b]
                           px-5 py-3 font-semibold text-white
                           shadow-lg shadow-[#970d4b]/25
                           hover:brightness-110
                           focus:outline-none
                           focus:ring-2 focus:ring-offset-2 focus:ring-[#970d4b]
                           transition">
                Masuk
            </button>

            {{-- Divider --}}
            <div class="flex items-center gap-3 pt-2">
                <div class="h-px flex-1 bg-slate-200"></div>
                <div class="text-xs sm:text-sm text-slate-400">Atau masuk dengan</div>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>

            {{-- Google --}}
            <div class="flex justify-center">
                <a href="{{ route('social.google.redirect') }}"
                   class="w-full sm:w-[85%]
                          flex items-center justify-center gap-2 rounded-2xl
                          border border-slate-200 bg-white
                          px-4 py-3 text-sm font-semibold text-slate-700
                          shadow-sm hover:shadow-md
                          hover:bg-slate-50 transition">
                    <svg class="h-5 w-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4" d="M533.5 278.4c0-17.4-1.4-34.1-4-50.4H272v95.3h147.3c-6.3 33.9-25 62.6-53.3 81.7v67h86.2c50.5-46.5 81.3-115 81.3-193.6z"/>
                        <path fill="#34A853" d="M272 544.3c72.6 0 133.6-24.1 178.2-65.4l-86.2-67c-24 16.1-54.8 25.6-92 25.6-70.8 0-130.8-47.9-152.3-112.2h-90v70.6C74.3 482.6 167.7 544.3 272 544.3z"/>
                        <path fill="#FBBC05" d="M119.7 325.3c-10.1-30-10.1-62.6 0-92.6v-70.6h-90c-39.3 78.6-39.3 171.2 0 249.8l90-70.6z"/>
                        <path fill="#EA4335" d="M272 107.7c39.5-.6 77.6 14 106.6 40.7l79.5-79.5C413.2 24.4 343.6-1.1 272 0 167.7 0 74.3 61.7 29.7 161.5l90 70.6C141.2 155.6 201.2 107.7 272 107.7z"/>
                    </svg>
                    Lanjut dengan Google
                </a>
            </div>

            <div class="pt-3 text-center text-sm text-slate-600">
                Belum Memiliki Akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#970d4b] hover:underline">
                    Registrasi Disini
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
