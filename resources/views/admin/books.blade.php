@extends('layout.mainlayout')

@section('title', 'Kelola Buku')

@section('content')

<section class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#98764f]">
            Admin Dashboard
        </p>

        <h1 class="mt-2 font-serif text-4xl font-semibold text-stone-900">
            Kelola Buku
        </h1>

        <p class="mt-3 text-sm text-stone-500">
            Tambah, edit, dan hapus data buku Alaisya Publishing.
        </p>
    </div>

    {{-- ADMIN NAVIGATION --}}
    <div class="mb-8 flex flex-wrap gap-3 text-xs font-semibold">
        <a href="{{ route('admin.books.index') }}"
           class="rounded-lg bg-[#19372c] px-4 py-3 text-white">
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

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Terdapat kesalahan:</p>

            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CREATE BOOK --}}
    <div class="mb-10 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

        <details open>

            <summary class="flex cursor-pointer items-center justify-between bg-[#fbfaf8] px-6 py-5">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-[#244536]">
                        Tambah Buku Baru
                    </h2>

                    <p class="mt-1 text-xs text-stone-500">
                        Masukkan informasi buku yang akan diterbitkan.
                    </p>
                </div>

                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#19372c] text-xl text-white">
                    +
                </span>
            </summary>

            <form
                action="{{ route('admin.books.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="grid gap-5 border-t border-stone-200 p-6 md:grid-cols-2"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Judul Buku *
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Penulis *
                    </label>

                    <input
                        type="text"
                        name="author"
                        value="{{ old('author') }}"
                        required
                        placeholder="Nama penulis"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Harga *
                    </label>

                    <input
                        type="text"
                        name="price"
                        value="{{ old('price') }}"
                        required
                        placeholder="Contoh: Rp 85.000"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Sampul Buku *
                    </label>

                    <input
                        type="file"
                        name="cover_file"
                        accept="image/*"
                        required
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                    >
                </div>

                <div class="md:col-span-2">

                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Kategori Buku
                    </label>

                    <select
                        name="category_ids[]"
                        multiple
                        size="5"
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                    >
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(in_array($category->id, (array) old('category_ids', [])))
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="mt-2 text-xs text-stone-500">
                        Pilih satu atau beberapa kategori. Gunakan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa.
                    </p>

                    <a href="{{ route('admin.book-categories.index') }}"
                       class="mt-2 inline-block text-xs font-semibold text-[#315b45]">
                        + Kelola Kategori Buku
                    </a>
                </div>

                <div class="flex justify-end md:col-span-2">

                    <button
                        type="submit"
                        class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white transition hover:bg-[#244536]"
                    >
                        Simpan Buku
                    </button>

                </div>

            </form>

        </details>
    </div>

    {{-- BOOK LIST --}}
    <div class="mb-5 flex items-center justify-between">
        <h2 class="font-serif text-2xl font-semibold text-stone-900">
            Daftar Buku
        </h2>

        <span class="text-sm text-stone-500">
            {{ $books->count() }} buku
        </span>
    </div>

    <div class="space-y-5">

        @forelse($books as $book)

            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white p-5 shadow-sm">

                <div class="flex flex-col gap-5 sm:flex-row">

                    <div class="h-36 w-24 shrink-0 overflow-hidden rounded-lg bg-stone-100">
                        <img
                            src="{{ asset($book->cover) }}"
                            alt="{{ $book->title }}"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="font-serif text-xl font-semibold text-stone-900">
                            {{ $book->title }}
                        </h3>

                        <p class="mt-2 text-sm text-stone-500">
                            Penulis: {{ $book->author }}
                        </p>

                        <p class="mt-1 text-sm text-stone-500">
                            Harga: {{ $book->price }}
                        </p>

                        <p class="mt-1 text-sm text-stone-500">
                            Kategori:
                            {{ $book->bookCategories->pluck('name')->join(', ') ?: 'Belum ada kategori' }}
                        </p>

                        <p class="mt-1 text-xs text-stone-400">
                            ID: {{ $book->id }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3">

                            <a
                                href="{{ url('/book/' . $book->id) }}"
                                target="_blank"
                                class="text-xs font-semibold text-[#315b45]"
                            >
                                Lihat Buku →
                            </a>

                            <form
                                action="{{ route('admin.books.destroy', $book) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-xs font-semibold text-red-600"
                                >
                                    Hapus Buku
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- EDIT BOOK --}}
                <details class="mt-5 border-t border-stone-100 pt-4">

                    <summary class="cursor-pointer text-xs font-semibold text-[#315b45]">
                        Edit Informasi Buku
                    </summary>

                    <form
                        action="{{ route('admin.books.update', $book) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 grid gap-5 md:grid-cols-2"
                    >
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Judul Buku
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ $book->title }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Penulis
                            </label>

                            <input
                                type="text"
                                name="author"
                                value="{{ $book->author }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Harga
                            </label>

                            <input
                                type="text"
                                name="price"
                                value="{{ $book->price }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Ganti Sampul
                            </label>

                            <input
                                type="file"
                                name="cover_file"
                                accept="image/*"
                                class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                            >

                            <p class="mt-1 text-xs text-stone-400">
                                Kosongkan jika tidak ingin mengganti sampul.
                            </p>
                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Kategori Buku
                            </label>

                            @php
                                $selectedBookCategories = $book->bookCategories
                                    ->pluck('id')
                                    ->toArray();
                            @endphp

                            <select
                                name="category_ids[]"
                                multiple
                                size="5"
                                class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                            >
                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(in_array($category->id, $selectedBookCategories))
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="flex justify-end md:col-span-2">

                            <button
                                type="submit"
                                class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white hover:bg-[#244536]"
                            >
                                Update Buku
                            </button>

                        </div>

                    </form>

                </details>

            </div>

        @empty

            <div class="rounded-xl border border-dashed border-stone-300 bg-white py-16 text-center text-sm text-stone-500">
                Belum ada data buku.
            </div>

        @endforelse

    </div>

</section>

@endsection