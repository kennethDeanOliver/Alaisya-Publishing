@extends('layout.mainlayout')

@section('title', 'Kontak')

@section('content')
@php
    $contactRows = collect($contacts ?? []);

    $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

<section class="border-b border-stone-200 bg-[#f4eee5]">
    <div class="mx-auto max-w-7xl px-6 py-12 md:py-16">
        <p class="text-xs font-semibold uppercase tracking-[.2em] text-[#98764f]">
            Jaringan Alaisya Publishing
        </p>
        <div class="mt-3 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="font-serif text-4xl font-semibold leading-tight text-stone-900 md:text-5xl">
                    Kontak Pihak Ketiga
                </h1>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-stone-600">
                    Direktori informasi kontak mitra dan pihak eksternal yang mendukung kegiatan
                    penerbitan serta operasional Alaisya Publishing.
                </p>
            </div>

            <div class="flex w-full items-center gap-4 rounded-xl border border-[#d8c7ae] bg-white/70 p-4 md:w-auto md:min-w-56">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#eee9e1] font-serif text-2xl text-[#8b6c45]">
                    {{ str_pad((string) $contactRows->count(), 2, '0', STR_PAD_LEFT) }}
                </span>
                <div>
                    <p class="text-xs font-medium text-stone-500">Jumlah kontak</p>
                    <p class="mt-0.5 font-serif text-xl font-semibold text-[#244536]">
                        {{ $contactRows->count() }} mitra
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-12 md:py-16">
    <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.18em] text-[#98764f]">
                Referensi dan informasi
            </p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-900">
                Daftar Kontak Mitra
            </h2>
        </div>
        <p class="text-xs leading-5 text-stone-500">
            Informasi kontak ditampilkan sesuai data yang tersedia.
        </p>
    </div>

    @if($isAdmin)
        <div class="mb-6 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
            <details>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 bg-[#fbfaf8] px-5 py-4 transition hover:bg-[#f4eee5] md:px-6">
                    <div>
                        <h3 class="font-serif text-lg font-semibold text-[#244536]">
                            Tambah Kontak Baru
                        </h3>
                        <p class="mt-1 text-xs text-stone-500">
                            Tambahkan informasi mitra atau pihak ketiga.
                        </p>
                    </div>

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#19372c] text-xl text-white">
                        +
                    </span>
                </summary>

                <form
                    action="{{ route('contacts.store') }}"
                    method="POST"
                    class="grid gap-5 border-t border-stone-200 p-5 sm:grid-cols-2 md:p-6"
                >
                    @csrf

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Nama Instansi / Mitra *
                        </label>
                        <input
                            type="text"
                            name="organization"
                            value="{{ old('organization') }}"
                            required
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="Nama instansi atau mitra"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Bidang
                        </label>
                        <input
                            type="text"
                            name="category"
                            value="{{ old('category') }}"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="Contoh: Percetakan Buku"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Narahubung
                        </label>
                        <input
                            type="text"
                            name="contact_person"
                            value="{{ old('contact_person') }}"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="Nama narahubung"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="email@example.com"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Telepon / WhatsApp
                        </label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="+62..."
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Alamat
                        </label>
                        <input
                            type="text"
                            name="address"
                            value="{{ old('address') }}"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="Alamat instansi atau mitra"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-xs font-semibold text-stone-700">
                            Deskripsi
                        </label>
                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-[#315b45] focus:ring-1 focus:ring-[#315b45]"
                            placeholder="Informasi tambahan mengenai mitra..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end sm:col-span-2">
                        <button
                            type="submit"
                            class="rounded-full bg-[#315b45] px-6 py-3 text-xs font-semibold text-white transition hover:bg-[#244536]"
                        >
                            Simpan Kontak
                        </button>
                    </div>
                </form>
            </details>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-stone-200 bg-[#fbfaf8] px-5 py-4 sm:flex-row sm:items-center sm:justify-between md:px-6">
            <div>
                <h3 class="font-serif text-lg font-semibold text-stone-900">Direktori Pihak Ketiga</h3>
                <p class="mt-1 text-xs text-stone-500">Kontak mitra, penyedia jasa, dan rekan kerja eksternal.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-[#d8c7ae] bg-[#f4eee5] px-3 py-1 text-[11px] font-semibold text-[#80633f]">
                {{ $contactRows->count() }} entri
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-300 border-collapse text-left">
                <thead class="bg-[#19372c] text-xs font-semibold text-white">
                    <tr>
                        <th scope="col" class="w-14 px-5 py-4 text-center">No.</th>
                        <th scope="col" class="px-5 py-4">Instansi / Mitra</th>
                        <th scope="col" class="px-5 py-4">Bidang</th>
                        <th scope="col" class="px-5 py-4">Narahubung</th>
                        <th scope="col" class="px-5 py-4">Email</th>
                        <th scope="col" class="px-5 py-4">Telepon / WhatsApp</th>
                        <th scope="col" class="px-5 py-4">Alamat</th>
                        @if($isAdmin)
                            <th scope="col" class="px-5 py-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-sm text-stone-600">
                    @forelse($contactRows as $contact)
                        @php
                            $email = data_get($contact, 'email');
                        @endphp
                        <tr class="transition hover:bg-[#fbfaf8]">
                            <td class="px-5 py-5 text-center text-xs font-semibold tabular-nums text-stone-400">
                                {{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-5 py-5">
                                <p class="font-semibold text-stone-800">
                                    {{ data_get($contact, 'organization', data_get($contact, 'name', '—')) }}
                                </p>
                                @if(data_get($contact, 'description'))
                                    <p class="mt-1 max-w-xs text-xs leading-5 text-stone-400">
                                        {{ data_get($contact, 'description') }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-5">
                                <span class="inline-flex rounded-full bg-[#eee9e1] px-3 py-1.5 text-[11px] font-medium text-[#765d3e]">
                                    {{ data_get($contact, 'category', 'Belum dikategorikan') }}
                                </span>
                            </td>
                            <td class="px-5 py-5 font-medium text-stone-700">
                                {{ data_get($contact, 'contact_person', data_get($contact, 'contact_name', '—')) }}
                            </td>
                            <td class="px-5 py-5">
                                @if($email)
                                    <a href="mailto:{{ $email }}" class="text-[#315b45] transition hover:text-[#98764f] hover:underline">
                                        {{ $email }}
                                    </a>
                                @else
                                    <span class="text-stone-400">—</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-5">
                                {{ data_get($contact, 'phone', data_get($contact, 'whatsapp', '—')) }}
                            </td>
                            <td class="max-w-xs px-5 py-5 leading-6">
                                {{ data_get($contact, 'address', '—') }}
                            </td>
                            @if($isAdmin && data_get($contact, 'id'))
                                <td class="px-5 py-5">
                                    <div class="flex flex-col items-center gap-3">

                                        <details class="w-full min-w-70">
                                            <summary class="cursor-pointer text-center text-xs font-semibold text-[#315b45] transition hover:text-[#98764f] hover:underline">
                                                Edit Kontak
                                            </summary>

                                            @php
                                                $isEditingThisContact =
                                                    (string) old('_form_contact_id') ===
                                                    (string) data_get($contact, 'id');

                                            @endphp

                                            <form
                                                action="{{ route('contacts.update', ['contact' => data_get($contact, 'id')]) }}"
                                                method="POST"
                                                class="mt-3 grid gap-3 rounded-lg border border-stone-200 bg-[#fbfaf8] p-4"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <input
                                                    type="hidden"
                                                    name="_form_contact_id"
                                                    value="{{ data_get($contact, 'id') }}"
                                                >

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Nama Instansi / Mitra *
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="organization"
                                                        value="{{ $isEditingThisContact ? old('organization', data_get($contact, 'organization', data_get($contact, 'name'))) : data_get($contact, 'organization', data_get($contact, 'name')) }}"
                                                        required
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Bidang
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="category"
                                                        value="{{ $isEditingThisContact ? old('category', data_get($contact, 'category')) : data_get($contact, 'category') }}"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Narahubung
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="contact_person"
                                                        value="{{ $isEditingThisContact ? old('contact_person', data_get($contact, 'contact_person')) : data_get($contact, 'contact_person') }}"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Email
                                                    </label>
                                                    <input
                                                        type="email"
                                                        name="email"
                                                        value="{{ $isEditingThisContact ? old('email', data_get($contact, 'email')) : data_get($contact, 'email') }}"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Telepon / WhatsApp
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="phone"
                                                        value="{{ $isEditingThisContact ? old('phone', data_get($contact, 'phone', data_get($contact, 'whatsapp'))) : data_get($contact, 'phone', data_get($contact, 'whatsapp')) }}"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Alamat
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="address"
                                                        value="{{ $isEditingThisContact ? old('address', data_get($contact, 'address')) : data_get($contact, 'address') }}"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-[11px] font-semibold text-stone-600">
                                                        Deskripsi
                                                    </label>
                                                    <textarea
                                                        name="description"
                                                        rows="3"
                                                        class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-[#315b45]"
                                                    >{{ $isEditingThisContact ? old('description', data_get($contact, 'description')) : data_get($contact, 'description') }}</textarea>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="mt-2 rounded-lg bg-[#315b45] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#244536]"
                                                >
                                                    Simpan Perubahan
                                                </button>
                                            </form>
                                        </details>

                                        <form
                                            action="{{ route('contacts.destroy', ['contact' => data_get($contact, 'id')]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-red-600 transition hover:text-red-800"
                                            >
                                                Hapus Kontak
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="px-6 py-16 text-center">
                                <p class="font-serif text-lg font-semibold text-stone-700">Belum ada kontak yang ditambahkan</p>
                                <p class="mt-2 text-sm text-stone-500">Informasi mitra akan ditampilkan di sini setelah tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
