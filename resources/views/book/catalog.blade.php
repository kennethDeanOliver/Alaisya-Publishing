@extends('layout.mainlayout')

@section('title', 'Katalog Buku')

@section('content')
@php
    $categories = $categories ?? ['Semua', 'Pendidikan', 'Sains & Teknologi', 'Ekonomi', 'Sosial', 'Budaya', 'Pengembangan Diri', 'Anak'];
    $activeCategory = request('category', 'Semua');
@endphp

<section class="border-b border-stone-200 bg-[#f4eee5]">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#98764f]">Jelajahi koleksi</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-stone-900">Katalog Buku</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">Temukan berbagai buku dari penulis kami dalam beragam kategori.</p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-10">
    <form method="GET" action="{{ url('/catalog') }}" class="grid gap-3 sm:grid-cols-[1fr_220px_auto]">
        <label class="sr-only" for="search">Cari buku atau penulis</label>
        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau kata kunci..." class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#315b45] focus:ring-2 focus:ring-[#315b45]/10">
        <label class="sr-only" for="category">Pilih kategori</label>
        <select id="category" name="category" class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm text-stone-700 focus:border-[#315b45]">
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-[#19372c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10291f]">Cari Buku</button>
    </form>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach($categories as $category)
            <a href="{{ url('/catalog') }}?category={{ urlencode($category) }}" class="rounded-full border px-4 py-2 text-xs font-medium transition {{ $activeCategory === $category ? 'border-[#19372c] bg-[#19372c] text-white' : 'border-stone-300 bg-white text-stone-600 hover:border-[#19372c]' }}">{{ $category }}</a>
        @endforeach
    </div>

    <div class="mt-9 flex items-center justify-between">
        <p class="text-sm text-stone-500">Menampilkan <span class="font-semibold text-stone-800">{{ $books->total() }}</span> buku</p>
        <select aria-label="Urutkan buku" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs text-stone-600">
            <option>Terbaru</option><option>Judul A–Z</option><option>Harga terendah</option>
        </select>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
        @forelse($books as $book)
            <article class="min-w-0">
                <a href="{{ url('/book/' . data_get($book, 'id')) }}" class="group block">
                    <div class="flex aspect-3/4 items-center justify-center overflow-hidden border border-stone-200 bg-[#e8e0d4] shadow-sm transition group-hover:-translate-y-1 group-hover:shadow-lg">
                        @if(data_get($book, 'cover'))
                            <img src="{{ asset(data_get($book, 'cover')) }}" alt="Sampul {{ data_get($book, 'title') }}" class="h-full w-full object-cover">
                        @else
                            <span class="px-4 text-center font-serif text-sm text-stone-600">{{ data_get($book, 'title') }}</span>
                        @endif
                    </div>
                    <p class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-[#98764f]">{{ data_get($book, 'category') }}</p>
                    <h2 class="mt-1 text-sm font-semibold leading-snug text-stone-900 group-hover:text-[#315b45]">{{ data_get($book, 'title') }}</h2>
                </a>
                <p class="mt-1 text-xs text-stone-500">{{ data_get($book, 'author') }}</p>
                <p class="mt-1 text-xs font-semibold text-stone-800">{{ data_get($book, 'price') }}</p>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-stone-300 py-16 text-center text-sm text-stone-500">Buku tidak ditemukan. Coba kata kunci atau kategori lain.</div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $books->links() }}
    </div>
</section>
@endsection