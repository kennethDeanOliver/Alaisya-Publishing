@extends('layout.mainlayout')

@section('title', 'Kelola ' . $heading)

@section('content')

<section class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8">

        <p class="text-xs font-semibold uppercase tracking-widest text-[#98764f]">
            Admin Dashboard
        </p>

        <h1 class="mt-2 font-serif text-4xl font-semibold text-stone-900">
            {{ $heading }}
        </h1>

        <p class="mt-3 text-sm text-stone-500">
            {{ $description }}
        </p>

    </div>

    {{-- NAVIGATION --}}
    <div class="mb-8 flex flex-wrap gap-3 text-xs font-semibold">

        <a href="{{ route('admin.books.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Buku
        </a>

        <a href="{{ route('admin.book-categories.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Kategori Buku
        </a>

        <a href="{{ route('admin.articles.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Artikel
        </a>

        <a href="{{ route('admin.article-categories.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Kategori Artikel
        </a>

        <a href="{{ route('admin.authors.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Penulis
        </a>

    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- ADD CATEGORY --}}
    <div class="mb-8 rounded-xl border border-stone-200 bg-white p-6 shadow-sm">

        <h2 class="font-serif text-xl font-semibold text-[#244536]">
            Tambah Kategori Baru
        </h2>

        <form
            action="{{ route($storeRoute) }}"
            method="POST"
            class="mt-5 flex flex-col gap-4 sm:flex-row"
        >
            @csrf

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="255"
                placeholder="Masukkan nama kategori"
                class="min-w-0 flex-1 rounded-lg border border-stone-300 px-4 py-3 text-sm"
            >

            <button
                type="submit"
                class="rounded-lg bg-[#19372c] px-7 py-3 text-sm font-semibold text-white hover:bg-[#10291f]"
            >
                + Tambah Kategori
            </button>

        </form>

    </div>

    {{-- CATEGORY LIST --}}
    <div class="mb-5 flex items-center justify-between">

        <h2 class="font-serif text-2xl font-semibold text-stone-900">
            Daftar Kategori
        </h2>

        <span class="text-sm text-stone-500">
            {{ $categories->count() }} kategori
        </span>

    </div>

    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

        @forelse($categories as $category)

            <div class="flex flex-col gap-4 border-b border-stone-100 p-5 last:border-0 sm:flex-row sm:items-center">

                <div class="flex-1">

                    <h3 class="font-serif text-lg font-semibold text-stone-900">
                        {{ $category->name }}
                    </h3>

                    <p class="mt-1 text-xs text-stone-500">
                        {{ $category->{$countField} }} {{ $countLabel }} menggunakan kategori ini.
                    </p>

                </div>

                {{-- EDIT CATEGORY --}}
                <form
                    action="{{ route($updateRoute, $category) }}"
                    method="POST"
                    class="flex flex-wrap gap-2"
                >
                    @csrf
                    @method('PUT')

                    <input
                        type="text"
                        name="name"
                        value="{{ $category->name }}"
                        required
                        maxlength="255"
                        class="min-w-0 rounded-lg border border-stone-300 px-3 py-2 text-sm"
                    >

                    <button
                        type="submit"
                        class="rounded-lg bg-[#315b45] px-4 py-2 text-xs font-semibold text-white"
                    >
                        Update
                    </button>

                </form>

                {{-- DELETE CATEGORY --}}
                <form
                    action="{{ route($destroyRoute, $category) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus kategori ini? Hubungan buku/artikel dengan kategori ini juga akan dihapus.')"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                    >
                        Hapus
                    </button>

                </form>

            </div>

        @empty

            <div class="py-16 text-center text-sm text-stone-500">
                Belum ada kategori.
            </div>

        @endforelse

    </div>

    <div class="mt-8">

        <a
            href="{{ route($backRoute) }}"
            class="inline-flex rounded-lg bg-[#19372c] px-6 py-3 text-xs font-semibold text-white hover:bg-[#10291f]"
        >
            ← Kembali ke Dashboard
        </a>

    </div>

</section>

@endsection