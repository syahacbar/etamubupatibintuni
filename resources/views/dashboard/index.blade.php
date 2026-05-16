@extends('layouts.app')

@section('title', 'Dashboard - E-Tamu Bupati')

@section('content')
<div class="container-fluid">
    <div class="page-title mb-4">
        <i class="fas fa-chart-line me-2"></i> Dashboard
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card blue">
                <h5><i class="fas fa-calendar-today me-2"></i> Tamu Hari Ini</h5>
                <div class="stat-number">{{ $totalHariIni ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card green">
                <h5><i class="fas fa-calendar-alt me-2"></i> Tamu Bulan Ini</h5>
                <div class="stat-number">{{ $totalBulanIni ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card orange">
                <h5><i class="fas fa-hourglass-half me-2"></i> Menunggu</h5>
                <div class="stat-number">{{ $statusCounts->get('menunggu')->total ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card purple">
                <h5><i class="fas fa-check me-2"></i> Diproses</h5>
                <div class="stat-number">{{ $statusCounts->get('diproses')->total ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Chart -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i> Statistik Kunjungan Bulanan
                    </h5>
                </div>
                <div class="card-body" style="position: relative; height: 300px;">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-list text-primary me-2"></i> Ringkasan Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Menunggu</span>
                            <span class="badge bg-secondary">{{ $statusCounts->get('menunggu')->total ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-secondary" style="width: {{ ($statusCounts->get('menunggu')->total ?? 0) * 10 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Diproses</span>
                            <span class="badge bg-warning">{{ $statusCounts->get('diproses')->total ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: {{ ($statusCounts->get('diproses')->total ?? 0) * 10 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Diterima</span>
                            <span class="badge bg-success">{{ $statusCounts->get('diterima')->total ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ ($statusCounts->get('diterima')->total ?? 0) * 10 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Ditolak</span>
                            <span class="badge bg-danger">{{ $statusCounts->get('ditolak')->total ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ ($statusCounts->get('ditolak')->total ?? 0) * 10 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Guests -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-users text-primary me-2"></i> Tamu Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Instansi</th>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tamuTerbaru ?? [] as $tamu)
                                    <tr>
                                        <td>
                                            <strong>{{ $tamu->nama_lengkap }}</strong><br>
                                            <small class="text-muted">{{ $tamu->user->name }}</small>
                                        </td>
                                        <td>{{ $tamu->instansi }}</td>
                                        <td>{{ $tamu->tanggal_kunjungan->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ statusBadgeColor($tamu->status) }}">
                                                {{ statusLabel($tamu->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('buku-tamu.show', $tamu->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Visitor Chart
    const ctx = document.getElementById('visitorChart').getContext('2d');
    const chartData = @json($bulananData ?? []);
    
    const labels = chartData.map(d => 'Bulan ' + d.bulan);
    const data = chartData.map(d => d.total);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: data,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#3498db',
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush
@endsection
