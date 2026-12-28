@extends('layout.mainlayout')

@section('title', 'Kelola Penulis')

@section('content')

<section class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#98764f]">
            Admin Dashboard
        </p>

        <h1 class="mt-2 font-serif text-4xl font-semibold text-stone-900">
            Kelola Penulis
        </h1>

        <p class="mt-3 text-sm text-stone-500">
            Tambah, edit, dan hapus informasi penulis.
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
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Artikel
        </a>

        <a href="{{ route('admin.article-categories.index') }}"
           class="rounded-lg border border-stone-300 bg-white px-4 py-3 text-stone-700">
            Kategori Artikel
        </a>

        <a href="{{ route('admin.authors.index') }}"
           class="rounded-lg bg-[#19372c] px-4 py-3 text-white">
            Penulis
        </a>

    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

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

    {{-- CREATE AUTHOR --}}
    <div class="mb-10 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

        <details open>

            <summary class="flex cursor-pointer items-center justify-between bg-[#fbfaf8] px-6 py-5">

                <div>
                    <h2 class="font-serif text-xl font-semibold text-[#244536]">
                        Tambah Penulis Baru
                    </h2>

                    <p class="mt-1 text-xs text-stone-500">
                        Masukkan profil penulis.
                    </p>
                </div>

                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#19372c] text-xl text-white">
                    +
                </span>

            </summary>

            <form
                action="{{ route('admin.authors.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="grid gap-5 border-t border-stone-200 p-6 md:grid-cols-2"
            >
                @csrf

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Nama Penulis *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Bidang / Profesi *
                    </label>

                    <input
                        type="text"
                        name="field"
                        value="{{ old('field') }}"
                        required
                        placeholder="Contoh: Penulis, Psikolog, Akademisi"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Jumlah Buku *
                    </label>

                    <input
                        type="number"
                        name="books"
                        value="{{ old('books', 0) }}"
                        min="0"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Inisial *
                    </label>

                    <input
                        type="text"
                        name="initials"
                        value="{{ old('initials') }}"
                        maxlength="5"
                        required
                        placeholder="Contoh: YFW"
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >
                </div>

                <div class="md:col-span-2">

                    <label class="mb-2 block text-xs font-semibold text-stone-700">
                        Foto Penulis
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
                        Biografi *
                    </label>

                    <textarea
                        name="bio"
                        rows="5"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                    >{{ old('bio') }}</textarea>

                </div>

                <div class="flex justify-end md:col-span-2">

                    <button
                        type="submit"
                        class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white hover:bg-[#244536]"
                    >
                        Simpan Penulis
                    </button>

                </div>

            </form>

        </details>

    </div>

    {{-- AUTHOR LIST --}}
    <div class="mb-5 flex items-center justify-between">

        <h2 class="font-serif text-2xl font-semibold text-stone-900">
            Daftar Penulis
        </h2>

        <span class="text-sm text-stone-500">
            {{ $authors->count() }} penulis
        </span>

    </div>

    <div class="space-y-5">

        @forelse($authors as $author)

            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white p-5 shadow-sm">

                <div class="flex items-center gap-5">

                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border border-[#d8c5a8] bg-[#eee7dc]">

                        @if($author->image)

                            <img
                                src="{{ asset($author->image) }}"
                                alt="{{ $author->name }}"
                                class="h-full w-full object-cover"
                            >

                        @else

                            <span class="font-serif text-2xl text-[#856744]">
                                {{ $author->initials }}
                            </span>

                        @endif

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="font-serif text-xl font-semibold text-stone-900">
                            {{ $author->name }}
                        </h3>

                        <p class="mt-1 text-sm text-[#8b6c45]">
                            {{ $author->field }}
                        </p>

                        <p class="mt-1 text-xs text-stone-500">
                            {{ $author->books }} buku diterbitkan
                        </p>

                    </div>

                </div>

                <p class="mt-5 text-sm leading-6 text-stone-500">
                    {{ $author->bio }}
                </p>

                <div class="mt-5 flex flex-wrap gap-4">

                    <form
                        action="{{ route('admin.authors.destroy', $author) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus penulis ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="text-xs font-semibold text-red-600"
                        >
                            Hapus Penulis
                        </button>

                    </form>

                </div>

                {{-- EDIT AUTHOR --}}
                <details class="mt-5 border-t border-stone-100 pt-4">

                    <summary class="cursor-pointer text-xs font-semibold text-[#315b45]">
                        Edit Informasi Penulis
                    </summary>

                    <form
                        action="{{ route('admin.authors.update', $author) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 grid gap-5 md:grid-cols-2"
                    >
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Nama Penulis
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ $author->name }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Bidang / Profesi
                            </label>

                            <input
                                type="text"
                                name="field"
                                value="{{ $author->field }}"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Jumlah Buku
                            </label>

                            <input
                                type="number"
                                name="books"
                                value="{{ $author->books }}"
                                min="0"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Inisial
                            </label>

                            <input
                                type="text"
                                name="initials"
                                value="{{ $author->initials }}"
                                maxlength="5"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >
                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Ganti Foto Penulis
                            </label>

                            <input
                                type="file"
                                name="image_file"
                                accept="image/*"
                                class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                            >

                            <p class="mt-1 text-xs text-stone-400">
                                Kosongkan jika tidak ingin mengganti foto.
                            </p>

                        </div>

                        <div class="md:col-span-2">

                            <label class="mb-2 block text-xs font-semibold text-stone-700">
                                Biografi
                            </label>

                            <textarea
                                name="bio"
                                rows="5"
                                required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                            >{{ $author->bio }}</textarea>

                        </div>

                        <div class="flex justify-end md:col-span-2">

                            <button
                                type="submit"
                                class="rounded-full bg-[#315b45] px-7 py-3 text-xs font-semibold text-white hover:bg-[#244536]"
                            >
                                Update Penulis
                            </button>

                        </div>

                    </form>

                </details>

            </div>

        @empty

            <div class="rounded-xl border border-dashed border-stone-300 bg-white py-16 text-center text-sm text-stone-500">
                Belum ada data penulis.
            </div>

        @endforelse

    </div>

</section>

@endsection