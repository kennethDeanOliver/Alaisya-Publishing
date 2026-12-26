<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
</head>
<body>
    <header class="sticky top-0 z-50 border-b border-stone-200 bg-[#faf8f5]/95 backdrop-blur">
        <div class="mx-auto grid max-w-7xl grid-cols-[1fr_auto_1fr] items-center gap-6 px-6 py-3">

            <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-3 justify-self-start">
                <img
                    src="{{ asset('images/logo.jpg') }}"
                    alt="Alaisya Publishing"
                    class="h-10 w-auto object-contain"
                >
            </a>

            <nav class="hidden items-center justify-self-center gap-6 text-xs font-medium lg:flex">

                <a href="{{ url('/home') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Beranda
                </a>

                <a href="{{ url('/catalog') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Katalog Buku
                </a>

                <a href="{{ url('/services') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Layanan
                </a>

                <a href="{{ url('/publishing') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Terbitkan Buku
                </a>

                <a href="{{ url('/authors') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Penulis
                </a>

                <a href="{{ url('/articles') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Artikel
                </a>

                <a href="{{ url('/about') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Tentang Kami
                </a>

                <a href="{{ url('/contacts') }}"
                class="text-stone-700 hover:text-[#244536] transition">
                    Kontak
                </a>

                @auth
    @if(auth()->user()->isAdmin())
        <a
            href="{{ route('admin.books.index') }}"
            class="font-semibold text-[#8b6c45] hover:text-[#244536] transition"
        >
            Admin
        </a>
    @endif
@endauth

            </nav>

            <div class="flex shrink-0 items-center justify-self-end gap-3">
                <a
                    href="mailto:alaisyaacademy@gmail.com"
                    class="hidden rounded-full bg-[#19372c] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#10291f] sm:inline-flex"
                >
                    Hubungi Kami
                </a>

                @guest
                    <a
                        href="{{ url('/login') }}"
                        class="inline-flex rounded-full border border-[#19372c] px-4 py-2.5 text-xs font-semibold text-[#19372c] transition hover:bg-[#19372c] hover:text-white"
                    >
                        Masuk
                    </a>
                @endguest

                @auth
                    <div class="min-w-0 text-right leading-tight">
                        <p class="max-w-24 truncate text-xs font-semibold text-[#244536] sm:max-w-36">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="hidden max-w-40 truncate text-[11px] text-stone-500 sm:block">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex rounded-full border border-stone-300 px-4 py-2.5 text-xs font-semibold text-stone-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700"
                        >
                            Keluar
                        </button>
                    </form>
                @endauth

            </div>
        </div>

        <div class="border-t border-stone-200 px-6 py-3 lg:hidden">
            <nav class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-5 gap-y-3 text-xs font-medium">

                <a href="{{ url('/') }}" class="text-stone-700">Beranda</a>
                <a href="{{ url('/catalog') }}" class="text-stone-700">Katalog Buku</a>
                <a href="{{ url('/services') }}" class="text-stone-700">Layanan</a>
                <a href="{{ url('/publishing') }}" class="text-stone-700">Terbitkan Buku</a>
                <a href="{{ url('/authors') }}" class="text-stone-700">Penulis</a>
                <a href="{{ url('/articles') }}" class="text-stone-700">Artikel</a>
                <a href="{{ url('/about') }}" class="text-stone-700">Tentang Kami</a>
                <a href="{{ url('/contacts') }}" class="text-stone-700">Kontak</a>

                @auth
    @if(auth()->user()->isAdmin())
        <a
            href="{{ route('admin.books.index') }}"
            class="font-semibold text-[#8b6c45]"
        >
            Admin Dashboard
        </a>
    @endif
@endauth

                @guest
                    <a
                        href="{{ url('/login') }}"
                        class="inline-flex rounded-full border border-[#19372c] px-4 py-2 font-semibold text-[#19372c] transition hover:bg-[#19372c] hover:text-white"
                    >
                        Masuk
                    </a>
                @endguest

                @auth
                    <div class="flex items-center gap-3">
                        <div class="max-w-40 leading-tight">
                            <p class="truncate font-semibold text-[#244536]">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="truncate text-[11px] text-stone-500">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf

                            <button
                                type="submit"
                                class="inline-flex rounded-full border border-stone-300 px-4 py-2 font-semibold text-stone-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth

            </nav>
        </div>
    </header>
</body>
</html>