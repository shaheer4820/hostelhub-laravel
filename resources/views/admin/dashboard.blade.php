@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="text-white mb-1">Admin Dashboard</h1>
    <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}!</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Total Students</small>
            <h3 class="mb-0 accent">{{ $totalStudents }}</h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Total Rooms</small>
            <h3 class="mb-0">{{ $totalRooms }}</h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Occupied Rooms</small>
            <h3 class="mb-0 text-warning">{{ $occupiedRooms }}</h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Available Rooms</small>
            <h3 class="mb-0 text-success">{{ $availableRooms }}</h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Pending Complaints</small>
            <h3 class="mb-0 text-danger">{{ $pendingComplaints }}</h3>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card bg-dark text-white p-3">
            <small class="text-muted">Total Revenue</small>
            <h3 class="mb-0">₹{{ number_format($totalRevenue, 0) }}</h3>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card bg-dark text-white">
            <div class="card-header border-secondary bg-transparent">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2" style="color:#00C896"></i>Fee Collection (Last 6 Months)</h5>
            </div>
            <div class="card-body">
                <canvas id="feeChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card bg-dark text-white h-100">
            <div class="card-header border-secondary bg-transparent">
                <h5 class="mb-0"><i class="fas fa-users me-2" style="color:#00C896"></i>Recent Students</h5>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-dark table-striped mb-0">
                    <thead>
                        <tr><th>Name</th><th>Room</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                        <tr>
                            <td>{{ $student->full_name }}<br><small class="text-muted">{{ $student->student_id }}</small></td>
                            <td>{{ $student->room->room_number ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $student->status == 'Active' ? 'bg-success' : 'bg-secondary' }}">{{ $student->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No students found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card bg-dark text-white">
    <div class="card-header border-secondary bg-transparent">
        <h5 class="mb-0"><i class="fas fa-comment-dots me-2" style="color:#00C896"></i>Recent Complaints</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentComplaints as $complaint)
                <tr>
                    <td>{{ $complaint->student->full_name ?? 'N/A' }}</td>
                    <td>{{ $complaint->title }}</td>
                    <td>
                        @if($complaint->status == 'Pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($complaint->status == 'In Progress')
                            <span class="badge bg-info">In Progress</span>
                        @else
                            <span class="badge bg-success">Resolved</span>
                        @endif
                    </td>
                    <td>{{ date('d M Y', strtotime($complaint->created_at)) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">No complaints found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('feeChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Revenue (₹)',
                data: @json($chartData),
                backgroundColor: 'rgba(0, 200, 150, 0.7)',
                borderColor: '#00C896',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#fff' } }
            },
            scales: {
                x: { ticks: { color: '#a0a0a0' }, grid: { color: '#2a2a2a' } },
                y: { ticks: { color: '#a0a0a0' }, grid: { color: '#2a2a2a' }, beginAtZero: true }
            }
        }
    });
</script>
@endpush
