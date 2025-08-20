@extends('layouts.app')

@section('content')
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Chart Pemesanan -->
        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-semibold mb-2">Pemesanan per Bulan ({{ now()->year }})</h2>
            <canvas id="bookingChart"></canvas>
        </div>

        <!-- Chart Status Kendaraan -->
        <div class="bg-white p-4 rounded shadow flex flex-col items-center">
            <h2 class="font-semibold mb-2">Status Kendaraan</h2>
            <div class="w-96 h-96"> <!-- kontrol ukuran pie chart -->
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // ==============================
        // CHART PEMESANAN PER BULAN
        // ==============================
        const bookingCtx = document.getElementById('bookingChart').getContext('2d');
        const monthly = @json($monthly);

        const monthLabels = Object.keys(monthly).map(m => {
            return new Date(2023, m-1).toLocaleString('id-ID', { month: 'long' });
        });
        const monthData = Object.values(monthly);

        new Chart(bookingCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Jumlah Pemesanan',
                    data: monthData,
                    backgroundColor: [
                        '#4F46E5','#22C55E','#F97316','#E11D48',
                        '#14B8A6','#0EA5E9','#FACC15','#A855F7',
                        '#6B7280','#10B981','#EF4444','#3B82F6'
                    ],
                    borderWidth: 1
                }]
            },
            options: { responsive: true }
        });

        // ==============================
        // PIE CHART STATUS KENDARAAN
        // ==============================
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusCounts = @json($statusCounts);

        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: Object.keys(statusCounts).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    label: 'Jumlah Kendaraan',
                    data: Object.values(statusCounts),
                    backgroundColor: [
                        '#4F46E5','#22C55E','#F97316','#E11D48',
                        '#14B8A6','#0EA5E9','#FACC15','#A855F7'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
@endsection
