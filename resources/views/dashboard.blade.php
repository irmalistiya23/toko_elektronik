@extends('layouts.sidebar')

@section('content')

<div class="content">
    <h1>Dashboard</h1>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            Total Barang<br>
            <strong>{{ $totalBarang }}</strong>
        </div>
        <div class="card">
            Total Kategori<br>
            <strong>{{ $totalKategori }}</strong>
        </div>
    </div>

    <!-- Grafik Pembelian -->
    <canvas id="chartPembelian"></canvas>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartPembelian').getContext('2d');

const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [
            {
                label: 'Total Harga',
                data: @json($totalsHarga),
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            },
            {
                label: 'Jumlah Barang Terjual',
                data: @json($totalsJumlah),
                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                mode: 'index',
                intersect: false
            }
        }
    }
});
</script>
@endsection
