<x-guest-layout>
    <div class="relative bg-white/95 backdrop-blur-xl
                rounded-[28px] sm:rounded-[32px]
                shadow-[0_30px_80px_-20px_rgba(0,0,0,0.25)]
                ring-1 ring-black/5
                px-6 py-8 sm:px-9 sm:py-10 md:px-11 md:py-11">

        {{-- Header --}}
        <div class="text-center">
            {{-- Logo --}}
            <div class="flex justify-center mb-5">
                <div class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl
                            bg-white shadow-lg ring-1 ring-black/5
                            flex items-center justify-center">
                    <img
                        src="{{ asset('build/assets/logoAkbid.png') }}"
                        alt="Logo Akbid Isma Husada"
                        class="h-10 sm:h-12 object-contain"
                    >
                </div>
            </div>

            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900">
                Buat Akun Baru
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Lengkapi data berikut untuk mendaftar
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('register') }}"
              class="mt-8 space-y-4">
            @csrf

            {{-- Nama --}}
            <div>
                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama Lengkap"
                    class="w-full rounded-2xl border-slate-200 bg-slate-50/70
                           px-4 py-3 text-sm sm:text-base
                           focus:border-[#970d4b] focus:ring-[#970d4b]"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            {{-- Email --}}
            <div>
                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="Alamat Email"
                    class="w-full rounded-2xl border-slate-200 bg-slate-50/70
                           px-4 py-3 text-sm sm:text-base
                           focus:border-[#970d4b] focus:ring-[#970d4b]"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            {{-- Password --}}
            <div x-data="{ show:false }" class="relative">
                <input
                    :type="show ? 'text' : 'password'"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Kata Sandi"
                    class="w-full rounded-2xl border-slate-200 bg-slate-50/70
                           px-4 py-3 pr-11 text-sm sm:text-base
                           focus:border-[#970d4b] focus:ring-[#970d4b]"
                />

                <button type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-3
                               flex items-center text-slate-400
                               hover:text-slate-600 transition">
                    <svg x-show="!show" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                 -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
                                 a9.956 9.956 0 012.042-3.368M6.223 6.223
                                 A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7
                                 a9.956 9.956 0 01-4.043 5.132M15 12a3 3 0 00-3-3L3 3"/>
                    </svg>
                </button>

                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            {{-- Konfirmasi Password --}}
            <div x-data="{ show:false }" class="relative">
                <input
                    :type="show ? 'text' : 'password'"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Konfirmasi Kata Sandi"
                    class="w-full rounded-2xl border-slate-200 bg-slate-50/70
                           px-4 py-3 pr-11 text-sm sm:text-base
                           focus:border-[#970d4b] focus:ring-[#970d4b]"
                />

                <button type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-3
                               flex items-center text-slate-400
                               hover:text-slate-600 transition">
                    <svg x-show="!show" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                 -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
                                 a9.956 9.956 0 012.042-3.368M6.223 6.223
                                 A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7
                                 a9.956 9.956 0 01-4.043 5.132M15 12a3 3 0 00-3-3L3 3"/>
                    </svg>
                </button>

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="mt-4 w-full rounded-2xl
                           bg-[#970d4b] px-5 py-3
                           font-semibold text-white
                           shadow-lg shadow-[#970d4b]/30
                           hover:brightness-110
                           focus:outline-none focus:ring-2
                           focus:ring-offset-2 focus:ring-[#970d4b]
                           transition">
                Daftar Akun
            </button>

            {{-- Footer --}}
            <div class="pt-4 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="font-semibold text-[#970d4b] hover:underline">
                    Masuk
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
