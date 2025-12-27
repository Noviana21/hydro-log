@extends('layouts.app')

@section('title', 'Dashboard - Hydro-Log')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<h1 class="text-3xl font-bold tracking-tight mt-2">Riwayat Data pH &amp; PPM</h1>
<p class="mt-1 text-sm text-slate-400">Pantau tren mingguan/bulanan per instalasi.</p>

<section class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-5">
    <div class="text-sm font-medium text-slate-200">Tren pH &amp; PPM (dummy)</div>
    <div class="mt-4 h-[280px]">
        <canvas id="phPpmChart" class="!h-full !w-full"></canvas>
    </div>
</section>

{{-- Data Mentah --}}
<section class="mt-12">
    <h2 class="text-2xl font-bold tracking-tight">Data Mentah</h2>

    <div class="mt-4 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <table class="w-full text-left text-xs">
            <thead class="bg-white/5 text-xs font-semibold uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4">
                        <div class="inline-flex items-center gap-2">
                            Tanggal &amp; Waktu
                            {{-- icon sort --}}
                            <svg class="h-4 w-4 opacity-70" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7 7l3-3 3 3H7zM13 13l-3 3-3-3h6z" />
                            </svg>
                        </div>
                    </th>
                    <th class="px-6 py-4">
                        <div class="inline-flex items-center gap-2">
                            pH
                            <svg class="h-4 w-4 opacity-70" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7 7l3-3 3 3H7zM13 13l-3 3-3-3h6z" />
                            </svg>
                        </div>
                    </th>
                    <th class="px-6 py-4">
                        <div class="inline-flex items-center gap-2">
                            PPM (EC)
                            <svg class="h-4 w-4 opacity-70" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7 7l3-3 3 3H7zM13 13l-3 3-3-3h6z" />
                            </svg>
                        </div>
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-white/10 text-slate-200">
                @php
                $rows = [
                ['2023-10-27 08:00', 6.1, 850],
                ['2023-10-27 07:00', 6.2, 845],
                ['2023-10-27 06:00', 6.1, 852],
                ['2023-10-27 05:00', 6.0, null],
                ];
                @endphp

                @foreach($rows as $r)
                <tr class="hover:bg-white/5">
                    <td class="px-6 py-5 text-sm">{{ $r[0] }}</td>
                    <td class="px-6 py-5 text-sm">{{ $r[1] }}</td>
                    <td class="px-6 py-5 text-sm">{{ $r[2] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    const phData = [5.8, 6.0, 6.6, 6.2, 6.4, 6.1, 6.3];
    const ppmData = [720, 760, 900, 840, 860, 830, 910];

    new Chart(document.getElementById('phPpmChart'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                    label: 'pH',
                    data: phData,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 2
                },
                {
                    label: 'PPM',
                    data: ppmData,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 2
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endpush
