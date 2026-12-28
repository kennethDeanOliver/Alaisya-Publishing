@extends('layout.mainlayout')

@section('title', 'Kelola Artikel')

@section('content')

<section class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#98764f]">
            Admin Dashboard
        </p>

        <h1 class="mt-2 font-serif text-4xl font-semibold text-stone-900">
            Kelola Artikel
        </h1>

        <p class="mt-3 text-sm text-stone-500">
            Tambah, edit, dan hapus artikel Alaisya Publishing.
        </p>
    </div>

    {{-- ADMIN NAVIGATION --}}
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
           class="rounded-lg bg-[#19372c] px-4 py-3 text-white">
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

    {{-- CREATE ARTICLE --}}
    <div class="mb-10 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

        <details open>

            <summary class="flex cursor-pointer items-center justify-between bg-[#fbfaf8] px-6 py-5">

                <div>
                    <h2 class="font-serif text-xl font-semibold text-[#244536]">
                        Tambah Artikel Baru
                    </h2>

                    <p class="mt-1 text-xs text-stone-500">
                        Masukkan informasi artikel.
                    </p>
                </div>

                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#19372c] text-xl text-white">
                    +
                </span>

            </summary>

            <form
                action="{{ route('admin.articles.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="grid gap-5 border-t border-stone-200 p-6 md:grid-cols-2"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Judul Artikel *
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
                        Slug URL
                    </label>

                    <input
                        type="text"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="Otomatis dibuat dari judul jika kosong"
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
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Tanggal *
                    </label>

                    <input
                        type="date"
                        name="date"
                        value="{{ old('date', now()->format('Y-m-d')) }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Waktu Membaca *
                    </label>

                    <input
                        type="text"
                        name="read_time"
                        value="{{ old('read_time') }}"
                        placeholder="Contoh: 5 menit membaca"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Gambar Artikel
                    </label>

                    <input
                        type="file"
                        name="image_file"
                        accept="image/*"
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                    >
                </div>

                <div class="md:col-span-2">

                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Kategori Artikel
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
                        Gunakan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa kategori.
                    </p>

                    <a href="{{ route('admin.article-categories.index') }}"
                       class="mt-2 inline-block text-xs font-semibold text-[#315b45]">
                        + Kelola Kategori Artikel
                    </a>

                </div>

                <div class="md:col-span-2">

                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Ringkasan Artikel *
                    </label>

                    <textarea
                        name="excerpt"
                        rows="3"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >{{ old('excerpt') }}</textarea>

                </div>

                <div class="md:col-span-2">

                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Isi Artikel
                    </label>

                    <textarea
                        name="content"
                        rows="8"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >{{ old('content') }}</textarea>

                </div>

                <div class="flex items-center gap-3 md:col-span-2">
                    <input
                        type="checkbox"
                        name="featured"
                        value="1"
                        @checked(old('featured'))
                        class="h-4 w-4 accent-[#315b45]"
                    >

                    <label class="text-sm text-stone-700">
                        Jadikan artikel utama (Featured Article)
                    </label>
                </div>

                <div class="flex justify-end md:col-span-2">

                    <button
                        type="submit"
                        class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white hover:bg-[#244536]"
                    >
                        Simpan Artikel
                    </button>

                </div>

            </form>

        </details>

    </div>

    {{-- ARTICLE LIST --}}
    <div class="mb-5 flex items-center justify-between">

        <h2 class="font-serif text-2xl font-semibold text-stone-900">
            Daftar Artikel
        </h2>

        <span class="text-sm text-stone-500">
            {{ $articles->count() }} artikel
        </span>

    </div>

    <div class="space-y-5">

        @forelse($articles as $article)

            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white p-5 shadow-sm">

                <div class="flex flex-col gap-5 sm:flex-row">

                    @if($article->image)
                        <div class="h-32 w-40 shrink-0 overflow-hidden rounded-lg bg-stone-100">
                            <img
                                src="{{ asset($article->image) }}"
                                alt="{{ $article->title }}"
                                class="h-full w-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">

                        @if($article->featured)
                            <span class="rounded-full bg-[#f4eee5] px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#98764f]">
                                Featured
                            </span>
                        @endif

                        <h3 class="mt-2 font-serif text-xl font-semibold text-stone-900">
                            {{ $article->title }}
                        </h3>

                        <p class="mt-2 text-xs text-stone-500">
                            Oleh {{ $article->author }} · {{ $article->date }}
                        </p>

                        <p class="mt-1 text-xs text-stone-500">
                            Kategori:
                            {{ $article->articleCategories->pluck('name')->join(', ') ?: 'Belum ada kategori' }}
                        </p>

                        <p class="mt-2 line-clamp-2 text-sm text-stone-500">
                            {{ $article->excerpt }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-4">

                            <a
                                href="{{ url('/articles/' . $article->slug) }}"
                                target="_blank"
                                class="text-xs font-semibold text-[#315b45]"
                            >
                                Lihat Artikel →
                            </a>

                            <form
                                action="{{ route('admin.articles.destroy', $article) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-xs font-semibold text-red-600"
                                >
                                    Hapus Artikel
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- EDIT ARTICLE --}}
                <details class="mt-5 border-t border-stone-100 pt-4">

                    <summary class="cursor-pointer text-xs font-semibold text-[#315b45]">
                        Edit Informasi Artikel
                    </summary>

                    <form
                        action="{{ route('admin.articles.update', $article) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 grid gap-5 md:grid-cols-2"
                    >
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Judul Artikel
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ $article->title }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Slug URL
                            </label>

                            <input
                                type="text"
                                name="slug"
                                value="{{ $article->slug }}"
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
                                value="{{ $article->author }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Tanggal
                            </label>

                            <input
                                type="date"
                                name="date"
                                value="{{ \Illuminate\Support\Carbon::parse($article->date)->format('Y-m-d') }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Waktu Membaca
                            </label>

                            <input
                                type="text"
                                name="read_time"
                                value="{{ $article->read_time }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Ganti Gambar
                            </label>

                            <input
                                type="file"
                                name="image_file"
                                accept="image/*"
                                class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                            >

                            <p class="mt-1 text-xs text-stone-400">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </p>
                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Kategori Artikel
                            </label>

                            @php
                                $selectedArticleCategories = $article->articleCategories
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
                                        @selected(in_array($category->id, $selectedArticleCategories))
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Ringkasan Artikel
                            </label>

                            <textarea
                                name="excerpt"
                                rows="3"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >{{ $article->excerpt }}</textarea>

                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Isi Artikel
                            </label>

                            <textarea
                                name="content"
                                rows="8"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >{{ $article->content }}</textarea>

                        </div>

                        <div class="flex items-center gap-3 md:col-span-2">

                            <input
                                type="checkbox"
                                name="featured"
                                value="1"
                                @checked($article->featured)
                                class="h-4 w-4 accent-[#315b45]"
                            >

                            <label class="text-sm text-stone-700">
                                Jadikan artikel utama (Featured Article)
                            </label>

                        </div>

                        <div class="flex justify-end md:col-span-2">

                            <button
                                type="submit"
                                class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white hover:bg-[#244536]"
                            >
                                Update Artikel
                            </button>

                        </div>

                    </form>

                </details>

            </div>

        @empty

            <div class="rounded-xl border border-dashed border-stone-300 bg-white py-16 text-center text-sm text-stone-500">
                Belum ada data artikel.
            </div>

        @endforelse

    </div>

</section>

@endsection