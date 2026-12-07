@extends('layout.mainlayout')

@section('title', data_get($book ?? [], 'title', 'Detail Buku') . ' | Alaisya Publishing')

@section('content')

<div class="mx-auto max-w-7xl px-6 py-6 text-xs text-stone-500">
    <a href="{{ url('/') }}" class="hover:text-[#315b45]">Beranda</a> <span class="mx-2">›</span>
    <a href="{{ url('/catalog') }}" class="hover:text-[#315b45]">Katalog Buku</a> <span class="mx-2">›</span>
    <span class="text-stone-800">{{ data_get($book, 'title') }}</span>
</div>

<section class="mx-auto grid max-w-7xl gap-10 px-6 pb-14 md:grid-cols-[minmax(260px,.85fr)_minmax(0,1.15fr)] md:gap-14">
    <div>
        <div class="mx-auto flex aspect-3/4 max-w-sm items-center justify-center overflow-hidden border border-stone-200 bg-[#e8e0d4] shadow-lg">
            @if(data_get($book, 'cover'))
                <img src="{{ asset(data_get($book, 'cover')) }}" alt="Sampul {{ data_get($book, 'title') }}" class="h-full w-full object-cover">
            @else
                <span class="px-8 text-center font-serif text-2xl">{{ data_get($book, 'title') }}</span>
            @endif
        </div>
    </div>

    <div class="py-2">
        <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#98764f]">{{ data_get($book, 'category') }}</p>
        <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight text-stone-900">{{ data_get($book, 'title') }}</h1>
        <p class="mt-4 text-sm text-stone-500">Penulis: <span class="font-semibold text-stone-800">{{ data_get($book, 'author') }}</span></p>

        <dl class="mt-7 grid grid-cols-2 gap-x-6 gap-y-4 border-y border-stone-200 py-6 text-sm">
            @foreach(['Kategori' => 'category', 'ISBN' => 'isbn', 'Tahun Terbit' => 'year', 'Jumlah Halaman' => 'pages'] as $label => $key)
                <div><dt class="text-xs text-stone-400">{{ $label }}</dt><dd class="mt-1 font-medium text-stone-800">{{ data_get($book, $key, '—') }}</dd></div>
            @endforeach
        </dl>

        <p class="mt-7 font-serif text-3xl font-semibold text-[#8b6c45]">{{ data_get($book, 'price') }}</p>
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="mailto:alaisyaacademy@gmail.com" class="rounded-lg border border-stone-400 px-7 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50">Tanya Ketersediaan</a>
        </div>
    </div>
</section>

<section class="border-t border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <h2 class="font-serif text-2xl font-semibold text-stone-900">Deskripsi Buku</h2>
        <p class="mt-4 max-w-4xl text-sm leading-7 text-stone-600">{{ data_get($book, 'description') }}</p>
    </div>
</section>

@php
    $reviewCollection = collect($reviews);
    $totalReviews = $reviewCollection->count();
    $averageRating = $totalReviews > 0
        ? $reviewCollection->avg('rating')
        : 0;
@endphp

<section class="border-t border-stone-200 bg-[#faf8f5]" id="reviews">
    <div class="mx-auto max-w-7xl px-6 py-12 md:py-16">

        <div class="mb-9">
            <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#98764f]">
                Pendapat Pembaca
            </p>

            <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-900">
                Ulasan Buku
            </h2>

            <p class="mt-2 text-sm text-stone-500">
                Simak pengalaman pembaca lainnya mengenai buku ini.
            </p>
        </div>

        <div class="grid gap-6 rounded-xl border border-stone-200 bg-white p-6 md:grid-cols-3 md:p-8">

            <div class="flex flex-col items-center justify-center border-b border-stone-200 pb-6 md:border-b-0 md:border-r md:pb-0">
                <p class="font-serif text-5xl font-semibold text-stone-900">
                    {{ number_format($averageRating, 1) }}
                </p>

                <div class="mt-3 text-xl tracking-widest text-[#c49b5b]">
                    {{ str_repeat('★', (int) round($averageRating)) }}{{ str_repeat('☆', 5 - (int) round($averageRating)) }}
                </div>

                <p class="mt-2 text-xs text-stone-500">
                    Berdasarkan {{ $totalReviews }} ulasan
                </p>
            </div>

            <div class="flex flex-col justify-center gap-3 md:col-span-2 md:px-6">

                @for($rating = 5; $rating >= 1; $rating--)
                    @php
                        $ratingCount = $reviewCollection->where('rating', $rating)->count();

                        $percentage = $totalReviews > 0
                            ? ($ratingCount / $totalReviews) * 100
                            : 0;
                    @endphp

                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-8 shrink-0 text-stone-600">
                            {{ $rating }} ★
                        </span>

                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100">
                            <div
                                class="h-full rounded-full bg-[#c49b5b]"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>

                        <span class="w-8 text-right text-stone-400">
                            {{ $ratingCount }}
                        </span>
                    </div>
                @endfor

            </div>
        </div>

        <div class="mt-10 rounded-xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">
            <h3 class="font-serif text-xl font-semibold text-stone-900">
                Tulis Ulasan
            </h3>

            <p class="mt-2 text-sm text-stone-500">
                Bagikan pengalaman Anda setelah membaca buku ini.
            </p>

            @if(session('success'))
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <p class="mt-3 text-sm text-stone-500">
                    Menulis ulasan sebagai
                    <span class="font-semibold text-[#244536]">
                        {{ auth()->user()->name }}
                    </span>
                </p>

                <form
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ url('/book/' . $book->id . '/reviews') }}"
                    class="mt-6 grid gap-5 sm:grid-cols-2"
                >
                    @csrf

                    <div>
                        <label for="rating" class="mb-2 block text-xs font-semibold text-stone-700">
                            Rating *
                        </label>

                        <select
                            id="rating"
                            name="rating"
                            required
                            class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                        >
                            <option value="">Pilih rating</option>

                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating') == $i)>
                                    {{ $i }} ★
                                </option>
                            @endfor
                        </select>

                        @error('rating')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="comment" class="mb-2 block text-xs font-semibold text-stone-700">
                            Ulasan *
                        </label>

                        <textarea
                            id="comment"
                            name="comment"
                            rows="4"
                            required
                            placeholder="Tuliskan ulasan Anda..."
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
                            Kirim Ulasan →
                        </button>
                    </div>
                </form>

            @else
                <div class="mt-6 rounded-lg border border-stone-200 bg-[#faf8f5] p-5">
                    <p class="text-sm text-stone-600">
                        Anda harus masuk ke akun terlebih dahulu untuk memberikan ulasan.
                    </p>

                    <a
                        href="{{ url('/login') }}"
                        class="mt-4 inline-flex rounded-lg bg-[#19372c] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                    >
                        Masuk untuk Menulis Ulasan →
                    </a>
                </div>
            @endauth
        </div>

        <div class="mt-10">

            <div class="mb-6 flex items-center justify-between">
                <h3 class="font-serif text-xl font-semibold text-stone-900">
                    Ulasan Pembaca ({{ $totalReviews }})
                </h3>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                @forelse($reviews as $review)
                    @php
                        $isOwner = auth()->check() && (int) auth()->id() === (int) data_get($review, 'user_id');
                        $isAdmin = auth()->check() && auth()->user()->isAdmin();
                    @endphp

                    <article class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">

                        <div class="flex items-start justify-between gap-4">

                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eee9e1] font-serif text-lg font-semibold text-[#8b6c45]">
                                    {{ strtoupper(substr($review->user?->name ?? 'P', 0, 1)) }}
                                </div>

                                <div>
                                    <h4 class="text-sm font-semibold text-stone-900">
                                        {{ $review->user?->name ?? 'Pengguna terdahulu' }}
                                    </h4>

                                    <p class="mt-1 text-xs text-stone-400">
                                        {{ data_get($review, 'date') }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0 text-sm tracking-wider text-[#c49b5b]">
                                {{ str_repeat('★', (int) data_get($review, 'rating', 0)) }}{{ str_repeat('☆', 5 - (int) data_get($review, 'rating', 0)) }}
                            </div>

                        </div>

                        <p class="mt-5 text-sm leading-7 text-stone-600">
                            {{ data_get($review, 'comment') }}
                        </p>

                        @if(data_get($review, 'image'))
                            <div class="mt-5 overflow-hidden rounded-lg border border-stone-200 bg-[#faf8f5]">
                                <img
                                    src="{{ asset('storage/' . $review->image) }}"
                                    alt="Foto ulasan dari {{ $review->user?->name ?? 'Pengguna terdahulu' }}"
                                    loading="lazy"
                                    class="max-h-80 w-full object-contain"
                                >
                            </div>
                        @endif
                        
                        @if($isOwner || $isAdmin)
                            <div class="mt-6 border-t border-stone-100 pt-4">

                                @if($isOwner)
                                    <details>
                                        <summary class="cursor-pointer text-xs font-semibold text-[#244536] transition hover:text-[#98764f]">
                                            Edit Ulasan
                                        </summary>

                                        <form
                                            action="{{ route('reviews.update', [
                                                'book' => data_get($book, 'id'),
                                                'review' => data_get($review, 'id')
                                            ]) }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                            class="mt-5 grid gap-4"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <div>
                                                <label class="mb-2 block text-xs font-semibold text-stone-700">
                                                    Rating *
                                                </label>

                                                <select
                                                    name="rating"
                                                    required
                                                    class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm"
                                                >
                                                    @for($i = 5; $i >= 1; $i--)
                                                        <option
                                                            value="{{ $i }}"
                                                            @selected(old('rating', data_get($review, 'rating')) == $i)
                                                        >
                                                            {{ $i }} ★
                                                        </option>
                                                    @endfor
                                                </select>

                                                @error('rating')
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="mb-2 block text-xs font-semibold text-stone-700">
                                                    Ulasan *
                                                </label>

                                                <textarea
                                                    name="comment"
                                                    rows="4"
                                                    required
                                                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm"
                                                >{{ old('comment', data_get($review, 'comment')) }}</textarea>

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

                                                @if(data_get($review, 'image'))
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
                                    action="{{ route('reviews.destroy', [
                                        'book' => data_get($book, 'id'),
                                        'review' => data_get($review, 'id')
                                    ]) }}"
                                    method="POST"
                                    class="{{ $isOwner ? 'mt-4' : '' }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-xs font-semibold text-red-600 transition hover:text-red-800"
                                    >
                                        Hapus Ulasan {{ $isAdmin && !$isOwner ? '(Admin)' : '' }}
                                    </button>
                                </form>

                            </div>
                        @endif
                    </article>

                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-stone-300 bg-white py-12 text-center">
                        <p class="font-serif text-xl text-stone-700">
                            Belum Ada Ulasan
                        </p>

                        <p class="mt-2 text-sm text-stone-500">
                            Jadilah pembaca pertama yang memberikan ulasan untuk buku ini.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
</section>
@endsection