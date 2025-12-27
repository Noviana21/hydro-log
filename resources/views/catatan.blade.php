@extends('layouts.app')

@section('title', 'Catatan Harian - Hydro-Log')

@section('content')
    <div class="max-w-4xl">
        <h1 class="text-3xl font-bold tracking-tight mt-2">Catat Data Harian</h1>
        <p class="mt-1 text-sm text-slate-400">
            Masukkan pengukuran pH dan PPM untuk instalasi Anda hari ini.
        </p>

        <section class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-6 shadow-sm">
            <form action="#" method="POST" class="space-y-6">
                {{-- Pilih Instalasi --}}
                <div>
                    <label class="text-sm font-medium text-slate-200">Pilih Instalasi</label>
                    <div class="mt-2">
                        <select
                            class="w-full rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100 outline-none
                                focus:ring-2 focus:ring-hijau-500/40">
                            <option value="" selected disabled>Pilih salah satu instalasi Anda</option>
                            <option>Instalasi A</option>
                            <option>Instalasi B</option>
                            <option>Instalasi C</option>
                        </select>
                    </div>
                </div>

                {{-- pH & PPM --}}
                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Nilai pH --}}
                    <div>
                        <label class="text-sm font-medium text-slate-200">Nilai pH</label>

                        <div id="ph-wrapper"
                            class="mt-2 flex items-center gap-3 rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3">
                            <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 3h6m-3 0v6m-4 8h8a4 4 0 0 0 0-8H8a4 4 0 0 0 0 8z"/>
                            </svg>

                            <input
                                id="ph"
                                type="text"
                                inputmode="decimal"
                                placeholder="Contoh: 6.5"
                                class="w-full bg-transparent text-sm text-slate-100 placeholder:text-slate-500 outline-none" />
                        </div>

                        <p id="ph-error" class="mt-2 hidden text-xs text-red-300">
                            Harap isi kolom ini. Rentang ideal: 5.5 - 6.5
                        </p>
                    </div>

                    {{-- Nilai PPM --}}
                    <div>
                        <label class="text-sm font-medium text-slate-200">Nilai PPM</label>

                        <div id="ppm-wrapper"
                            class="mt-2 flex items-center gap-3 rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3">
                            <svg class="h-5 w-5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3s7 7 7 12a7 7 0 0 1-14 0c0-5 7-12 7-12z"/>
                            </svg>

                            <input
                                id="ppm"
                                type="number"
                                placeholder="Contoh: 800"
                                class="w-full bg-transparent text-sm text-slate-100 placeholder:text-slate-500 outline-none" />
                        </div>
                    </div>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="text-sm font-medium text-slate-200">Catatan <span class="text-slate-400">(opsional)</span></label>
                    <textarea
                        rows="5"
                        placeholder="Tulis observasi tambahan di sini..."
                        class="mt-2 w-full resize-none rounded-xl border border-hijau-500/30 bg-hijau-950 px-4 py-3 text-sm text-slate-100
                            placeholder:text-slate-500 outline-none focus:ring-2 focus:ring-hijau-500/40"></textarea>
                </div>

                {{-- Action --}}
                <div class="flex items-center justify-end">
                    <button
                        id="submitBtn"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-hijau-600 px-5 py-3 text-sm font-semibold text-slate-200
                            hover:bg-hijau-700 active:translate-y-[1px]">
                        {{-- icon simpan --}}
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 5a2 2 0 0 1 2-2h8l4 4v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 3v6h6V3"/>
                        </svg>
                        Simpan Data
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('submitBtn');
    if (!btn) return;

    btn.addEventListener('click', function () {
        const ph = document.getElementById('ph');
        const ppm = document.getElementById('ppm');

        const phWrapper = document.getElementById('ph-wrapper');
        const ppmWrapper = document.getElementById('ppm-wrapper');

        const phError = document.getElementById('ph-error');

        let valid = true;

        // reset
        phWrapper.classList.remove('border-red-500/40');
        ppmWrapper.classList.remove('border-red-500/40');
        phWrapper.classList.add('border-emerald-500/30');
        ppmWrapper.classList.add('border-emerald-500/30');
        phError.classList.add('hidden');

        // pH wajib
        if (ph.value.trim() === '') {
            phWrapper.classList.remove('border-emerald-500/30');
            phWrapper.classList.add('border-red-500/40');
            phError.classList.remove('hidden');
            valid = false;
        }

        // PPM wajib
        if (ppm.value.trim() === '') {
            ppmWrapper.classList.remove('border-emerald-500/30');
            ppmWrapper.classList.add('border-red-500/40');
            valid = false;
        }

        if (valid) {
            alert('Form valid (sementara)');
        }
    });
});
</script>
@endpush
