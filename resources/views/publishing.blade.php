@extends('layout.mainlayout')

@section('title', 'Terbitkan Buku Anda')

@section('content')
<section class="bg-[#f4eee5]">
    <div class="mx-auto grid max-w-7xl items-center gap-8 px-6 py-10 md:grid-cols-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#98764f]">Wujudkan naskah Anda</p>
            <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight text-stone-900 md:text-5xl">Terbitkan Buku Anda</h1>
            <p class="mt-4 max-w-xl text-sm leading-7 text-stone-600">Kami membuka kesempatan bagi Anda untuk menerbitkan karya. Ikuti langkah-langkah berikut dan kirimkan naskah Anda kepada Alaisya Publishing.</p>
        </div>
        <div class="h-48 overflow-hidden rounded-xl bg-[#d8c7ae] md:h-60">
            <img src="{{ asset('images/book-typing.jpg') }}" alt="Penulis sedang bekerja dengan naskah" class="h-full w-full object-cover" onerror="this.style.display='none';">
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-10">
    <div class="grid gap-4 rounded-xl border border-stone-200 bg-white p-5 sm:grid-cols-5">
        @foreach([
            ['1', 'Kirim Naskah atau Proposal'],
            ['2', 'Seleksi dan Evaluasi'],
            ['3', 'Kesepakatan Penerbitan'],
            ['4', 'Editing dan Produksi'],
            ['5', 'Terbit dan Distribusi'],
        ] as $step)
            <div class="flex items-center gap-3 sm:flex-col sm:items-start">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#b99a70] font-serif text-lg text-[#8b6c45]">{{ $step[0] }}</span>
                <p class="text-sm font-semibold text-stone-700">{{ $step[1] }}</p>
            </div>
        @endforeach
    </div>
</section>


<section class="mx-auto max-w-7xl px-6 pb-16">

    @auth

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1.7fr)_minmax(260px,1fr)]">

            <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm md:p-8">

                <h2 class="font-serif text-2xl font-semibold text-stone-900">
                    Ajukan Naskah Anda
                </h2>

                <p class="mt-2 text-sm text-stone-500">
                    Isi informasi berikut. Tim kami akan menghubungi Anda
                    untuk proses selanjutnya.
                </p>

                <div class="mt-6 rounded-lg border border-[#d8c7ae] bg-[#faf8f5] p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#98764f]">
                        Akun Pengirim
                    </p>

                    <div class="mt-3 flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#19372c] font-serif text-lg font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-stone-800">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="truncate text-xs text-stone-500">
                                {{ auth()->user()->email }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-stone-500">
                        Pengajuan naskah ini akan tercatat pada akun Anda.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('manuscripts.store') }}"
                    enctype="multipart/form-data"
                    class="mt-7 grid gap-5 sm:grid-cols-2"
                >
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-xs font-semibold text-stone-700">
                            Nama Lengkap *
                        </label>

                        <input
                            id="name"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none focus:border-[#315b45]"
                        >

                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-xs font-semibold text-stone-700">
                            Nomor Telepon&sol;WhatsApp *
                        </label>

                        <input
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none focus:border-[#315b45]"
                        >

                        @error('phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="mb-2 block text-xs font-semibold text-stone-700">
                            Judul Buku *
                        </label>

                        <input
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none focus:border-[#315b45]"
                        >

                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="mb-2 block text-xs font-semibold text-stone-700">
                            Kategori Buku *
                        </label>

                        <input
                            id="category"
                            name="category"
                            value="{{ old('category') }}"
                            required
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none focus:border-[#315b45]"
                        >

                        @error('category')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="message" class="mb-2 block text-xs font-semibold text-stone-700">
                            Pesan (opsional)
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            class="w-full rounded-lg border border-stone-300 px-3 py-3 text-sm outline-none focus:border-[#315b45]"
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="manuscript" class="mb-2 block text-xs font-semibold text-stone-700">
                            Upload Naskah / Proposal *
                        </label>

                        <input
                            id="manuscript"
                            type="file"
                            name="manuscript"
                            accept=".pdf,.doc,.docx"
                            required
                            class="block w-full rounded-lg border border-stone-300 bg-white text-sm text-stone-600 file:mr-4 file:border-0 file:bg-[#eee9e1] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-stone-700"
                        >

                        <p class="mt-2 text-xs text-stone-400">
                            Format PDF/DOC/DOCX. Maksimal 20 MB.
                        </p>

                        @error('manuscript')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="cover" class="mb-2 block text-xs font-semibold text-stone-700">
                            Gambar Sampul Buku (Opsional)
                        </label>

                        <input
                            id="cover"
                            type="file"
                            name="cover"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full rounded-lg border border-stone-300 bg-white text-sm text-stone-600 file:mr-4 file:border-0 file:bg-[#eee9e1] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-stone-700"
                        >

                        <p class="mt-2 text-xs text-stone-400">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('cover')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="sm:col-span-2 rounded-lg bg-[#19372c] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10291f]"
                    >
                        Kirim Naskah
                    </button>

                </form>
            </div>

            <aside class="h-fit rounded-xl bg-[#eee9e1] p-6">

                <h2 class="font-serif text-xl font-semibold text-stone-900">
                    Panduan Naskah
                </h2>

                <ul class="mt-5 space-y-4 text-sm leading-6 text-stone-600">
                    @foreach([
                        'Naskah orisinal dan belum pernah diterbitkan.',
                        'Format naskah sesuai template yang ditentukan.',
                        'Cantumkan sinopsis dan profil penulis.',
                        'Lengkapi data yang diminta pada formulir.',
                    ] as $guide)
                        <li class="flex gap-3">
                            <span class="text-[#98764f]">✓</span>
                            <span>{{ $guide }}</span>
                        </li>
                    @endforeach
                </ul>

            </aside>

        </div>

        <div class="mt-10 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

            <div class="border-b border-stone-200 px-6 py-5 md:px-8">
                <h2 class="font-serif text-2xl font-semibold text-stone-900">
                    Naskah yang Telah Dikirim
                </h2>

                <p class="mt-2 text-sm text-stone-500">
                    Daftar naskah atau proposal yang pernah Anda ajukan
                    melalui akun ini.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-162.5 border-collapse text-left">

                    <thead class="bg-[#eee9e1] text-xs font-semibold uppercase tracking-wider text-stone-600">
                        <tr>
                            <th class="px-6 py-4">Judul Buku</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Nama Penulis</th>
                            <th class="px-6 py-4">Tanggal Dikirim</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-100 text-sm text-stone-700">

                        @forelse(($manuscripts ?? []) as $manuscript)

                            <tr class="transition hover:bg-[#faf8f5]">

                                <td class="px-6 py-5 font-semibold text-stone-800">
                                    {{ data_get($manuscript, 'title') }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ data_get($manuscript, 'category', '—') }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ data_get($manuscript, 'name', '—') }}
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap text-stone-500">
                                    {{ data_get($manuscript, 'created_at')
                                        ? \Illuminate\Support\Carbon::parse(data_get($manuscript, 'created_at'))->format('d M Y')
                                        : '—'
                                    }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <p class="font-serif text-xl text-stone-700">
                                        Belum Ada Naskah
                                    </p>

                                    <p class="mt-2 text-sm text-stone-500">
                                        Anda belum pernah mengirimkan naskah atau proposal.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    @else

        <div class="rounded-xl border border-stone-200 bg-white px-6 py-16 text-center shadow-sm md:px-12">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#eee9e1]">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    class="h-8 w-8 text-[#315b45]"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 0h10.5c.828 0 1.5.672 1.5 1.5v7.5c0 .828-.672 1.5-1.5 1.5H6.75c-.828 0-1.5-.672-1.5-1.5V12c0-.828.672-1.5 1.5-1.5Z"
                    />
                </svg>
            </div>

            <h2 class="mt-6 font-serif text-2xl font-semibold text-stone-900">
                Login Diperlukan
            </h2>

            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-stone-500">
                Anda harus masuk ke akun Alaisya Publishing terlebih dahulu
                untuk mengajukan naskah dan melihat daftar naskah yang
                pernah Anda kirimkan.
            </p>

            <a
                href="{{ url('/login') }}"
                class="mt-7 inline-flex rounded-lg bg-[#19372c] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#10291f]"
            >
                Login ke Akun
            </a>

        </div>

    @endauth

</section>
@endsection