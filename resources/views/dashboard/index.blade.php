@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back, ' . Auth::user()->name)

@section('styles')
<style>
    .stat-icon-blue   { background: #dbeafe; color: #2563eb; }
    .stat-icon-green  { background: #dcfce7; color: #16a34a; }
</style>
@endsection

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon stat-icon-blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="text-muted small">Total Users</div>
                <div class="fw-bold fs-4">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon stat-icon-green"><i class="bi bi-person-vcard-fill"></i></div>
            <div>
                <div class="text-muted small">Total Customers</div>
                <div class="fw-bold fs-4">{{ $totalCustomers }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="icon" style="background:#f3e8ff;color:#9333ea;"><i class="bi bi-calendar-check"></i></div>
            <div>
                <div class="text-muted small">Today</div>
                <div class="fw-bold fs-6">{{ now()->format('M d, Y') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-bar-chart me-2 text-primary"></i>Customers Added (Last 6 Months)
            </div>
            <div class="card-body">
                <canvas id="customersChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Customers by Type
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart
    new Chart(document.getElementById('customersChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Customers',
                data: {!! json_encode($counts) !!},
                backgroundColor: 'rgba(79,70,229,0.7)',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Doughnut Chart
    const typeLabels = {!! json_encode(array_keys($typeLabels)) !!};
    const typeCounts = {!! json_encode(array_values($typeLabels)) !!};
    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: typeLabels.length ? typeLabels : ['No Data'],
            datasets: [{
                data: typeCounts.length ? typeCounts : [1],
                backgroundColor: ['#4f46e5', '#f59e0b', '#10b981'],
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endsection