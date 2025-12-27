@extends('layouts.app')

@section('title', 'Instalasi - Hydro-Log')

@section('content')
<div class="mx-auto w-full max-w-6xl px-2 sm:px-4">
    {{-- Header --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight mt-2">Manajemen Instalasi</h1>
            <p class="mt-1 text-sm text-slate-400">Kelola semua instalasi hidroponik Anda di satu tempat.</p>
        </div>

        <button id="openModalBtn"
            type="button"
            class="inline-flex items-center gap-2 rounded-xl bg-hijau-600 px-4 py-3 text-sm font-semibold text-slate-200
                hover:bg-hijau-700 active:translate-y-[1px]">
            <span class="text-lg leading-none">+</span>
            Tambah Instalasi Baru
        </button>
    </div>

    {{-- Toolbar: search + dropdown --}}
    <div class="mt-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:gap-4">
        <div class="relative w-full lg:flex-[3]">
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
                </svg>
            </span>

            <input
                type="text"
                placeholder="Cari instalasi berdasarkan nama..."
                class="w-full rounded-xl border border-white/10 bg-white/5 pl-11 pr-4 py-3 text-sm text-slate-100
                    placeholder:text-slate-500 outline-none focus:ring-2 focus:ring-hijau-500/40">
        </div>

        <select
            class="w-full lg:flex-[1] rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100 outline-none focus:ring-2 focus:ring-hijau-500/40">
            <option selected>Semua Tanaman</option>
            <option>Selada</option>
            <option>Tomat</option>
            <option>Herbal</option>
        </select>
    </div>

    {{-- Grid Card --}}
    @php
        $items = [
            [
                'name' => 'Instalasi Selada Merah',
                'jenis' => 'Selada',
                'tanggal' => '15 Okt 2023',
                'img' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1200&q=60',
            ],
            [
                'name' => 'Sistem DFT Tomat Ceri',
                'jenis' => 'Tomat',
                'tanggal' => '10 Sep 2023',
                'img' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=1200&q=60',
            ],
            [
                'name' => 'Kebun Herbal Vertikal',
                'jenis' => 'Herbal',
                'tanggal' => '28 Agu 2023',
                'img' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=60',
            ],
            [
                'name' => 'NFT Butterhead',
                'jenis' => 'Selada',
                'tanggal' => '05 Jul 2023',
                'img' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=1200&q=60',
            ],
        ];
    @endphp

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($items as $it)
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5 flex flex-col">
                <div class="h-36 w-full overflow-hidden bg-black/20">
                    <img src="{{ $it['img'] }}"
                        alt="{{ $it['name'] }}"
                        class="h-full w-full object-cover opacity-95">
                </div>

                <div class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-100">{{ $it['name'] }}</div>
                            <div class="mt-2 text-xs text-slate-400">
                                Jenis Tanaman: <span class="text-slate-200">{{ $it['jenis'] }}</span>
                            </div>
                            <div class="mt-1 text-xs text-slate-500">
                                Dibuat: <span class="text-slate-300">{{ $it['tanggal'] }}</span>
                            </div>
                        </div>

                        {{-- titik 3 --}}
                        <button type="button" class="rounded-lg p-2 text-slate-400 hover:bg-white/5 hover:text-slate-200">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 7a2 2 0 1 0-0.001-4.001A2 2 0 0 0 12 7zm0 7a2 2 0 1 0-0.001-4.001A2 2 0 0 0 12 14zm0 7a2 2 0 1 0-0.001-4.001A2 2 0 0 0 12 21z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>

{{-- Modal Tambah Instalasi --}}
<div id="modalOverlay" class="fixed inset-0 z-50 hidden">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/60"></div>

    {{-- modal box --}}
    <div class="relative mx-auto mt-24 w-[92%] max-w-2xl rounded-2xl border border-white/10 bg-hijau-950 p-6 shadow-xl">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-100">Tambah Instalasi Baru</h3>
                <p class="mt-1 text-sm text-slate-400">Isi data instalasi untuk ditambahkan ke daftar.</p>
            </div>

            <button id="closeModalBtn" type="button"
                class="rounded-lg p-2 text-slate-400 hover:bg-white/5 hover:text-slate-200">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="#" method="POST" class="mt-6 space-y-5">
            {{-- Nama Instalasi --}}
            <div>
                <label class="text-sm font-medium text-slate-200">Nama Instalasi</label>
                <input
                    type="text"
                    placeholder="Contoh: Rak NFT Selada Depan Rumah"
                    class="mt-2 w-full rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100 placeholder:text-slate-500 outline-none focus:ring-2 focus:ring-hijau-500/40">
            </div>

            {{-- Jenis Tanaman --}}
            <div>
                <label class="text-sm font-medium text-slate-200">Jenis Tanaman</label>
                <select
                    class="mt-2 w-full rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100 outline-none
                    focus:ring-2 focus:ring-hijau-500/40">
                    <option value="" selected disabled>Pilih jenis tanaman</option>
                    <option>Selada</option>
                    <option>Tomat</option>
                    <option>Herbal</option>
                </select>
            </div>

            {{-- Lokasi (opsional) --}}
            <div>
                <label class="text-sm font-medium text-slate-200">Lokasi <span class="text-slate-400">(opsional)</span></label>
                <input
                    type="text"
                    placeholder="Contoh: Teras Belakang, Lantai 2"
                    class="mt-2 w-full rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100 placeholder:text-slate-500 outline-none focus:ring-2 focus:ring-hijau-500/40">
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button id="cancelBtn" type="button"
                    class="rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10">
                    Batal
                </button>
                <button type="button"
                    class="rounded-xl bg-hijau-600 px-5 py-3 text-sm font-semibold text-slate-200 hover:bg-hijau-700 active:translate-y-[1px]">
                    Simpan Instalasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('modalOverlay');
    const openBtn = document.getElementById('openModalBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    const open = () => overlay.classList.remove('hidden');
    const close = () => overlay.classList.add('hidden');

    openBtn?.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    cancelBtn?.addEventListener('click', close);

    // klik backdrop untuk tutup
    overlay?.addEventListener('click', (e) => {
        if (e.target === overlay) close();
    });

    // ESC untuk tutup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !overlay.classList.contains('hidden')) close();
    });
});
</script>
@endpush
