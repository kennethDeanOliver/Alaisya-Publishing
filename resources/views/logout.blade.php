@extends('layout.mainlayout')

@section('title', 'Keluar dari Akun')

@section('content')
<section class="bg-[#f4eee5]">
    <div class="mx-auto max-w-7xl px-6 py-12 md:py-16">
        <div class="mx-auto max-w-xl rounded-xl border border-stone-200 bg-white p-6 text-center shadow-sm sm:p-9">
            <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#98764f]">
                Alaisya Publishing
            </p>

            @auth
                <h1 class="mt-3 font-serif text-3xl font-semibold text-stone-900 sm:text-4xl">
                    Keluar dari Akun?
                </h1>
                <p class="mt-3 text-sm leading-7 text-stone-600">
                    Anda sedang masuk sebagai
                </p>

                <div class="mt-5 rounded-lg bg-[#f4eee5] px-5 py-4">
                    <p class="text-sm font-semibold text-[#244536]">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="mt-1 text-xs text-stone-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <p class="mt-5 text-sm leading-7 text-stone-600">
                    Apakah Anda yakin ingin keluar dari akun Anda?
                </p>

                <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-[#19372c] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f] sm:w-auto"
                        >
                            Ya, Keluar
                        </button>
                    </form>

                    <a
                        href="{{ url('/home') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-stone-300 px-6 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        Batal
                    </a>
                </div>
            @else
                <h1 class="mt-3 font-serif text-3xl font-semibold text-stone-900 sm:text-4xl">
                    Anda Belum Masuk
                </h1>
                <p class="mt-3 text-sm leading-7 text-stone-600">
                    Tidak ada akun yang sedang aktif. Silakan masuk untuk melanjutkan.
                </p>
                <a
                    href="{{ url('/login') }}"
                    class="mt-7 inline-flex rounded-lg bg-[#19372c] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                >
                    Ke Halaman Masuk
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection
