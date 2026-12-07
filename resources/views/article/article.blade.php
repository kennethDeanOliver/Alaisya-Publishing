@extends('layout.mainlayout')

@php
    $title = data_get($article, 'title');
    $slug = data_get($article, 'slug');
    $category = data_get($article, 'category');
    $author = data_get($article, 'author');
    $dateValue = data_get($article, 'date');
    $dateLabel = $dateValue
        ? \Illuminate\Support\Carbon::parse($dateValue)->translatedFormat('d F Y')
        : null;
    $excerpt = data_get($article, 'excerpt');
    $coverImage = data_get($article, 'image');
    $readTime = data_get($article, 'read_time');
    $content = data_get($article, 'content');
@endphp

@section('title', $title . ' | Artikel Alaisya Publishing')

@section('content')
<section class="border-b border-stone-200 bg-[#f4eee5]">
    <div class="mx-auto max-w-4xl px-6 py-10 md:py-14">
        <div class="mb-8 flex flex-wrap items-center gap-2 text-xs text-stone-500">
            <a href="{{ url('/') }}" class="transition hover:text-[#315b45]">Beranda</a>
            <span>/</span>
            <a href="{{ url('/articles') }}" class="transition hover:text-[#315b45]">Artikel</a>
            <span>/</span>
            <span class="text-stone-700">{{ $category }}</span>
        </div>

        <a href="{{ url('/articles') }}" class="mb-7 inline-flex items-center gap-2 text-sm font-semibold text-[#315b45] transition hover:text-[#98764f]">
            <span aria-hidden="true">←</span> Kembali ke Artikel
        </a>

        <span class="inline-flex rounded-full border border-[#c9b18d] bg-white/60 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#8b6c45]">
            {{ $category }}
        </span>

        <h1 class="mt-5 font-serif text-3xl font-semibold leading-tight text-stone-900 sm:text-4xl md:text-5xl">
            {{ $title }}
        </h1>

        @if($excerpt)
            <p class="mt-6 max-w-3xl text-base leading-7 text-stone-600 md:text-lg md:leading-8">
                {{ $excerpt }}
            </p>
        @endif

        <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-3 border-t border-stone-300/80 pt-5 text-xs text-stone-500">
            <span>Oleh <span class="font-semibold text-stone-800">{{ $author }}</span></span>
            @if($dateLabel)
                <span class="hidden text-stone-300 sm:inline">|</span>
                <time datetime="{{ \Illuminate\Support\Carbon::parse($dateValue)->toDateString() }}">{{ $dateLabel }}</time>
            @endif
            @if($readTime)
                <span class="hidden text-stone-300 sm:inline">|</span>
                <span>{{ $readTime }}</span>
            @endif
        </div>
    </div>
</section>

<section class="mx-auto max-w-5xl px-6 pt-9 md:pt-12">
    <div class="relative flex min-h-55 items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-linear-to-br from-[#e8dfd2] via-[#d8c7ae] to-[#a58e6d] shadow-sm md:min-h-107.5">
        @if($coverImage)
            <img src="{{ asset($coverImage) }}" alt="{{ $title }}" class="absolute inset-0 h-full w-full object-cover">
        @else
            <div class="relative z-10 mx-6 flex min-h-47.5 w-full max-w-xl items-center justify-center border border-white/70 bg-[#f4eee5]/75 p-8 text-center shadow-lg backdrop-blur-sm md:min-h-75">
                <div>
                    <span class="text-[10px] font-semibold uppercase tracking-[.28em] text-[#98764f]">Alaisya Publishing</span>
                    <div class="mx-auto my-5 h-px w-14 bg-[#98764f]"></div>
                    <p class="font-serif text-2xl leading-snug text-stone-800 md:text-4xl">{{ $title }}</p>
                    <p class="mt-4 text-xs text-stone-500">Ruang untuk gagasan dan cerita</p>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-12 md:py-16">
    <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-[minmax(0,2fr)_minmax(260px,.85fr)] lg:gap-14">
        <article class="min-w-0">
            <div class="mb-8 flex items-center justify-between border-b border-stone-200 pb-5">
                <span class="text-xs font-semibold uppercase tracking-[.16em] text-[#98764f]">Isi Artikel</span>
                <a href="{{ url('/articles') }}" class="text-xs font-semibold text-[#315b45] hover:text-[#98764f]">Artikel lainnya →</a>
            </div>

            <div class="space-y-7 text-sm leading-8 text-stone-700 md:text-base">
                @if($content)
                    <div class="whitespace-pre-line">{{ $content }}</div>
                @else
                    <p>Konten artikel akan ditampilkan di sini. Masukkan isi artikel melalui data yang dikirimkan oleh controller pada field <code>content</code> atau <code>sections</code>.</p>
                    <p>Untuk membuat artikel lebih mudah dibaca, pisahkan pembahasan menjadi beberapa paragraf dan gunakan subjudul ketika berpindah ke topik baru.</p>
                @endif
            </div>

            <div class="mt-12 border-t border-stone-200 pt-7">
                <a href="{{ url('/articles') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#315b45] transition hover:text-[#98764f]">
                    <span aria-hidden="true">←</span> Lihat Artikel Lainnya
                </a>
            </div>
        </article>

        <aside class="space-y-6">
            <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#98764f]">Tentang Alaisya Publishing</p>
                <h2 class="mt-3 font-serif text-2xl font-semibold leading-snug text-stone-900">Setiap Gagasan Layak Menemukan Pembacanya.</h2>
                <p class="mt-4 text-sm leading-6 text-stone-600">Alaisya Publishing mendampingi penulis menghadirkan karya yang berkualitas, bermakna, dan siap menjangkau pembaca.</p>
                <a href="{{ url('/about') }}" class="mt-5 inline-flex text-sm font-semibold text-[#315b45] hover:text-[#98764f]">Mengenal Kami →</a>
            </div>

            <div class="rounded-xl bg-[#19372c] p-6 text-white">
                <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#d8c19e]">Punya Gagasan?</p>
                <h2 class="mt-3 font-serif text-2xl font-semibold leading-snug">Wujudkan Naskah Anda Menjadi Buku.</h2>
                <p class="mt-3 text-sm leading-6 text-white/70">Mulai perjalanan penerbitan Anda bersama Alaisya Publishing.</p>
                <a href="{{ url('/publishing') }}" class="mt-6 inline-flex rounded-lg bg-[#f7f2e9] px-5 py-3 text-sm font-semibold text-[#19372c] transition hover:bg-white">Pelajari Prosesnya →</a>
            </div>
        </aside>
    </div>
</section>

<section id="comments" class="border-t border-stone-200 bg-[#faf8f5]">
    <div class="mx-auto max-w-5xl px-6 py-12 md:py-16">

        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#98764f]">
                Diskusi Pembaca
            </p>

            <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-900">
                Komentar
            </h2>

            <p class="mt-2 text-sm text-stone-500">
                Bagikan pendapat dan tanggapan Anda mengenai artikel ini.
            </p>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
            <h3 class="font-serif text-xl font-semibold text-stone-900">
                Tinggalkan Komentar
            </h3>

            <p class="mt-2 text-sm text-stone-500">
                Kami ingin mendengar pendapat Anda!
            </p>

            @if(session('success'))
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <p class="mt-3 text-sm text-stone-500">
                    Menulis komentar sebagai
                    <span class="font-semibold text-[#244536]">
                        {{ auth()->user()->name }}
                    </span>
                </p>

                <form
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ url('/articles/' . $slug . '/comments') }}"
                    class="mt-6 grid gap-5 sm:grid-cols-2"
                >
                    @csrf

                    <div class="sm:col-span-2">
                        <label for="comment" class="mb-2 block text-xs font-semibold text-stone-700">
                            Komentar *
                        </label>

                        <textarea
                            id="comment"
                            name="comment"
                            rows="5"
                            required
                            placeholder="Tuliskan pendapat Anda mengenai artikel ini..."
                            class="w-full resize-y rounded-lg border border-stone-300 px-4 py-3 text-sm"
                        >{{ old('comment') }}</textarea>

                        @error('comment')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="image" class="mb-2 block text-xs font-semibold text-stone-700">
                            Foto Pendukung (Opsional)
                        </label>

                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full rounded-lg border border-stone-300 bg-white text-sm file:mr-4 file:border-0 file:bg-[#19372c] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-white"
                        >

                        @error('image')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button
                            type="submit"
                            class="rounded-lg bg-[#19372c] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                        >
                            Kirim Komentar →
                        </button>
                    </div>
                </form>

            @else
                <div class="mt-6 rounded-lg border border-stone-200 bg-[#faf8f5] p-5">
                    <p class="text-sm text-stone-600">
                        Anda harus masuk ke akun terlebih dahulu untuk memberikan komentar.
                    </p>

                    <a
                        href="{{ url('/login') }}"
                        class="mt-4 inline-flex rounded-lg bg-[#19372c] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                    >
                        Masuk untuk Berkomentar →
                    </a>
                </div>
            @endauth
        </div>

        <div class="mt-10">

            <div class="mb-6 flex items-center justify-between">
                <h3 class="font-serif text-xl font-semibold text-stone-900">
                    Komentar Pembaca
                </h3>

                <span class="text-xs text-stone-500">
                    {{ count($comments) }} komentar
                </span>
            </div>

            <div class="space-y-4">

                @forelse($comments as $comment)
                    @php
                        $isOwner = auth()->check() && (int) auth()->id() === (int) data_get($comment, 'user_id');
                        $isAdmin = auth()->check() && auth()->user()->isAdmin();
                    @endphp

                    <article class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eee9e1] font-serif text-lg font-semibold text-[#8b6c45]">
                                {{ strtoupper(substr($comment->user?->name ?? 'P', 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="text-sm font-semibold text-stone-900">
                                        {{ $comment->user?->name ?? 'Pengguna terdahulu' }}
                                    </h4>

                                    <time class="text-xs text-stone-400">
                                        {{ data_get($comment, 'date') }}
                                    </time>
                                </div>

                                <p class="mt-3 text-sm leading-7 text-stone-600">
                                    {{ data_get($comment, 'comment') }}
                                </p>

                                @if(data_get($comment, 'image'))
                                    <div class="mt-5 overflow-hidden rounded-lg border border-stone-200 bg-[#faf8f5]">
                                        <img
                                            src="{{ asset('storage/' . $comment->image) }}"
                                            alt="Foto komentar dari {{ $comment->user?->name ?? 'Pengguna terdahulu' }}"
                                            loading="lazy"
                                            class="max-h-80 w-full object-contain"
                                        >
                                    </div>
                                @endif

                            </div>
                        </div>

                        @if($isOwner || $isAdmin)
                            <div class="mt-5 border-t border-stone-100 pt-4">

                                @if($isOwner)
                                    <details>
                                        <summary class="cursor-pointer text-xs font-semibold text-[#244536] transition hover:text-[#98764f]">
                                            Edit Komentar
                                        </summary>

                                        <form
                                            action="{{ route('comments.update', [
                                                'article' => $slug,
                                                'comment' => data_get($comment, 'id')
                                            ]) }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                            class="mt-5 grid gap-4"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="mb-2 block text-xs font-semibold text-stone-700">
                                                    Komentar *
                                                </label>

                                                <textarea
                                                    name="comment"
                                                    rows="4"
                                                    required
                                                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                                                >{{ old('comment', data_get($comment, 'comment')) }}</textarea>

                                                @error('comment')
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="mb-2 block text-xs font-semibold text-stone-700">
                                                    Ganti Foto (Opsional)
                                                </label>

                                                <input
                                                    type="file"
                                                    name="image"
                                                    accept=".jpg,.jpeg,.png,.webp"
                                                    class="block w-full rounded-lg border border-stone-300 bg-white text-sm file:mr-4 file:border-0 file:bg-[#19372c] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-white"
                                                >

                                                @if(data_get($comment, 'image'))
                                                    <label class="mt-3 flex items-center gap-2 text-xs text-stone-600">
                                                        <input
                                                            type="checkbox"
                                                            name="remove_image"
                                                            value="1"
                                                            class="rounded border-stone-300 text-[#19372c] focus:ring-[#315b45]"
                                                        >
                                                        Hapus foto saat ini
                                                    </label>
                                                @endif

                                                @error('image')
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-[#19372c] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#10291f]"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </form>
                                    </details>
                                @endif

                                <form
                                    action="{{ route('comments.destroy', [
                                        'article' => $slug,
                                        'comment' => data_get($comment, 'id')
                                    ]) }}"
                                    method="POST"
                                    class="{{ $isOwner ? 'mt-4' : '' }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-xs font-semibold text-red-600 transition hover:text-red-800"
                                    >
                                        Hapus Komentar {{ $isAdmin && !$isOwner ? '(Admin)' : '' }}
                                    </button>
                                </form>

                            </div>
                        @endif
                    </article>

                @empty
                    <div class="rounded-xl border border-dashed border-stone-300 bg-white py-12 text-center">
                        <h4 class="font-serif text-xl text-stone-700">
                            Belum Ada Komentar
                        </h4>

                        <p class="mt-2 text-sm text-stone-500">
                            Jadilah orang pertama yang memberikan komentar!
                        </p>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
</section>
@endsection