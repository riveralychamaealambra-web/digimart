@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- HEADER CARD --}}
<div class="bg-white shadow-sm p-4 rounded-4 mb-4" style="border-radius: 12px;">
    <h3 class="fw-bold m-0" style="color:#232323;">
        Admin Dashboard
    </h3>
    <p class="text-muted m-0" style="font-size: 17px;">
        Welcome back, Administrator.
    </p>
</div>

{{-- STATS ROW --}}
<div class="row g-4">

    <div class="col-md-3">
        <div class="stat-card text-center">
            <i class="bi bi-box-seam text-primary" style="font-size: 40px;"></i>
            <p class="stat-label mt-2">Total Products</p>
            <h2 class="stat-value">{{ $productCount }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-center">
            <i class="bi bi-tags text-warning" style="font-size: 40px;"></i>
            <p class="stat-label mt-2">Total Categories</p>
            <h2 class="stat-value">{{ $categoryCount }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-center">
            <i class="bi bi-cart-check text-success" style="font-size: 40px;"></i>
            <p class="stat-label mt-2">Total Orders</p>
            <h2 class="stat-value">{{ $orderCount }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-center">
            <i class="bi bi-people text-danger" style="font-size: 40px;"></i>
            <p class="stat-label mt-2">Total Users</p>
            <h2 class="stat-value">{{ $userCount }}</h2>
        </div>
    </div>

</div>

<hr class="my-5">

{{-- BAR GRAPH (Single Chart Version) --}}
<div class="shadow-sm p-4 bg-white"
     style="border-radius: 20px; height: 430px;">

    <h5 class="fw-semibold mb-3 text-secondary d-flex align-items-center">
        <i class="bi bi-bar-chart-line-fill me-2 text-primary"></i>
        System Overview (Summary Statistics)
    </h5>

    <div style="height: 340px;">
        <canvas id="barChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    Chart.defaults.font.family = "Inter, system-ui, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = "#444";
    Chart.defaults.maintainAspectRatio = false;

    /* BAR CHART */
    const barChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['Products', 'Categories', 'Orders', 'Users'],
            datasets: [{
                label: 'Total Count',
                data: [
                    {{ $productCount }},
                    {{ $categoryCount }},
                    {{ $orderCount }},
                    {{ $userCount }}
                ],
                backgroundColor: [
                    '#4f8bff',
                    '#ffb84d',
                    '#3ac47d',
                    '#ff5f5f'
                ],
                borderRadius: 10,
                barThickness: 100,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "#1f1f1f",
                    titleFont: { weight: '600' },
                    cornerRadius: 6,
                    padding: 10
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: "600" }}
                },
                y: {
                    beginAtZero: true,
                    grid: { color: "#ececec" }
                }
            }
        }
    });
</script>

@endsection
