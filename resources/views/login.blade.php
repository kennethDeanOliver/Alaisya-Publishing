@extends('layout.mainlayout')

@section('title', 'Masuk')

@section('content')
<section class="bg-[#f4eee5]">
    <div class="mx-auto max-w-7xl px-6 py-12 md:py-16">
        <div class="mx-auto max-w-md">
            <div class="mb-7 text-center">
                <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#98764f]">
                    Selamat datang kembali
                </p>
                <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight text-stone-900">
                    Masuk ke Akun Anda
                </h1>
                <p class="mt-3 text-sm leading-7 text-stone-600">
                    Masuk untuk melanjutkan aktivitas Anda di Alaisya Publishing.
                </p>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                <form action="{{ url('/login') }}" method="POST" class="grid gap-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold text-stone-700">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-2 focus:ring-[#315b45]/10"
                            placeholder="nama@email.com"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-xs font-semibold text-stone-700">
                            Kata Sandi
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-2 focus:ring-[#315b45]/10"
                            placeholder="Masukkan kata sandi"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="mt-1 w-full rounded-lg bg-[#19372c] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                    >
                        Masuk
                    </button>
                </form>
            </div>

            <p class="mt-5 text-center text-xs leading-6 text-stone-500">
                Pastikan alamat email dan kata sandi yang Anda masukkan sudah benar.
            </p>
        </div>
    </div>
</section>
@endsection
