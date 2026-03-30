@extends('layouts.admin')

@section('content')
<div class="flex min-h-screen bg-gray-100">

    <!-- Main Content -->
    <div class="flex-1 bg-gray-100 min-h-screen px-4 sm:px-6 lg:px-8 py-6">

        <!-- Dashboard Heading -->
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Home</h2>

            <!-- Data Laporan -->
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Data Laporan</h3>
            <!-- Filter Tanggal -->
            <section class="mb-8">
                <form action="{{ route('landingadmin') }}" method="GET" class="flex flex-wrap items-end gap-4 mb-6 overflow-x-auto">
                    <div class="flex flex-col min-w-[150px]">
                        <label for="start_date" class="block text-sm text-gray-700">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="border rounded p-2 w-full">
                    </div>
                    <div class="flex flex-col min-w-[150px]">
                        <label for="end_date" class="block text-sm text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="border rounded p-2 w-full">
                    </div>
                    <div class="min-w-[100px]">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">Filter</button>
                    </div>
                    @if(request('start_date') || request('end_date'))
                        <div class="min-w-[100px]">
                            <a href="{{ route('landingadmin') }}" class="text-red-600 underline block">Reset</a>
                        </div>
                    @endif
                </form>
                @php
                    $laporanCards = [
                        ['label' => 'Jumlah Laporan', 'value' => $jumlahLaporan, 'bg' => 'bg-gray-200'],
                        ['label' => 'Belum Diproses', 'value' => $belumDiproses, 'bg' => 'bg-red-200'],
                        ['label' => 'Diterima', 'value' => $diterima, 'bg' => 'bg-blue-200'],
                        ['label' => 'Diproses', 'value' => $diproses, 'bg' => 'bg-yellow-200'],
                        ['label' => 'Selesai', 'value' => $selesai, 'bg' => 'bg-green-200'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($laporanCards as $card)
                    <div class="{{ $card['bg'] }} p-6 rounded-lg shadow transition-transform transform hover:scale-105 hover:shadow-lg">
                        <p class="text-sm text-gray-700">{{ $card['label'] }}</p>
                        <p class="text-2xl font-bold mt-2 text-gray-900" data-stat="{{ $card['label'] }}">{{ $card['value'] }}</p>
                    </div>
                    @endforeach
                </div>

            <!-- Grafik Laporan per Bulan -->
            <div class="bg-white mt-6 p-4 rounded-lg shadow">
                <h4 class="text-base font-semibold text-gray-700 mb-2">Grafik Laporan per Bulan</h4>
                <div class="w-full overflow-x-auto">
                    <canvas id="laporanBulananChart" class="max-w-full h-64"></canvas>
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <section>
            <h3 class="text-xl font-semibold text-gray-700 mb-4">Statistik</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ([
                    'Tribun' => $tribun,
                    'Kompas' => $kompas,
                    'Grid' => $grid
                ] as $label => $value)
                <div class="bg-white p-6 rounded-lg shadow transition-transform transform hover:scale-105 hover:shadow-lg">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold mt-2 text-gray-800" data-grup="{{ $label }}">{{ $value }}</p>
                </div>
                @endforeach
            </div>

            <!-- Grafik Statistik Grup -->
            <div class="bg-white mt-6 p-4 rounded-lg shadow">
                <h4 class="text-base font-semibold text-gray-700 mb-2">Grafik Statistik Grup</h4>
                <div class="w-full overflow-x-auto">
                    <canvas id="grupChart" class="max-w-full h-48"></canvas>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<!-- Chart.js dan Plugin Zoom -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>

<script>
    let laporanBulananChart, grupChart;

    function initCharts(labels, data, tribun, kompas, grid) {
        const laporanBulananCtx = document.getElementById('laporanBulananChart').getContext('2d');
        laporanBulananChart = new Chart(laporanBulananCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: data,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#3b82f6',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    zoom: {
                        pan: { enabled: true, mode: 'x', modifierKey: 'ctrl' },
                        zoom: {
                            pinch: { enabled: true },
                            wheel: { enabled: true },
                            mode: 'x'
                        }
                    },
                    tooltip: { mode: 'index', intersect: false }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                scales: {
                    x: { title: { display: true, text: 'Bulan' } },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        title: { display: true, text: 'Jumlah Laporan' }
                    }
                }
            }
        });

        const grupCtx = document.getElementById('grupChart').getContext('2d');
        grupChart = new Chart(grupCtx, {
            type: 'bar',
            data: {
                labels: ['Tribun', 'Kompas', 'Grid'],
                datasets: [{
                    label: 'Jumlah',
                    data: [tribun, kompas, grid],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });
    }

    function updateDashboard() {
        fetch("{{ url('/dashboard/statistik/full') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}")
            .then(res => res.json())
            .then(data => {
                // Update teks statistik
                document.querySelectorAll('[data-stat="Jumlah Laporan"]').forEach(el => el.textContent = data.jumlahLaporan);
                document.querySelectorAll('[data-stat="Belum Diproses"]').forEach(el => el.textContent = data.belumDiproses);
                document.querySelectorAll('[data-stat="Diterima"]').forEach(el => el.textContent = data.diterima);
                document.querySelectorAll('[data-stat="Diproses"]').forEach(el => el.textContent = data.diproses);
                document.querySelectorAll('[data-stat="Selesai"]').forEach(el => el.textContent = data.selesai);

                document.querySelectorAll('[data-grup="Tribun"]').forEach(el => el.textContent = data.tribun);
                document.querySelectorAll('[data-grup="Kompas"]').forEach(el => el.textContent = data.kompas);
                document.querySelectorAll('[data-grup="Grid"]').forEach(el => el.textContent = data.grid);

                // Update chart laporan per bulan
                laporanBulananChart.data.labels = data.labels;
                laporanBulananChart.data.datasets[0].data = data.data;
                laporanBulananChart.update();

                // Update chart grup
                grupChart.data.datasets[0].data = [data.tribun, data.kompas, data.grid];
                grupChart.update();
            });
    }

    // Jalankan di awal dan auto-refresh setiap 10 detik
    document.addEventListener('DOMContentLoaded', () => {
        initCharts(@json($labels), @json($data), {{ $tribun }}, {{ $kompas }}, {{ $grid }});
        setInterval(updateDashboard, 1000);
    });
</script>

@endsection