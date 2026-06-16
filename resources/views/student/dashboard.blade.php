@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Student Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}!</p>
    </div>
</div>

@if(!$student)
    <div class="alert alert-warning">Your student profile is not linked. Please contact the admin.</div>
@else
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card card-dark text-white p-3">
            <small class="text-muted">Full Name</small>
            <h5 class="mb-0">{{ $student->full_name }}</h5>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card card-dark text-white p-3">
            <small class="text-muted">Student ID</small>
            <h5 class="mb-0 accent">{{ $student->student_id }}</h5>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card card-dark text-white p-3">
            <small class="text-muted">Room Number</small>
            <h5 class="mb-0">{{ $student->room->room_number ?? 'Not Assigned' }}</h5>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card card-dark text-white p-3">
            <small class="text-muted">Monthly Rent</small>
            <h5 class="mb-0">₹{{ number_format($student->room->rent ?? 0, 2) }}</h5>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-dark text-white p-3 text-center">
            <i class="fas fa-exclamation-circle fa-2x accent mb-2"></i>
            <h3 class="mb-0">{{ $pendingComplaintsCount }}</h3>
            <small class="text-muted">Pending Complaints</small>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card card-dark text-white">
            <div class="card-header border-secondary bg-transparent">
                <h5 class="mb-0"><i class="fas fa-money-bill me-2 accent"></i>Fee Status</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-dark table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fees as $fee)
                        <tr>
                            <td>{{ $fee->month }}</td>
                            <td>{{ $fee->year }}</td>
                            <td>₹{{ number_format($fee->amount, 2) }}</td>
                            <td>{{ date('d M Y', strtotime($fee->due_date)) }}</td>
                            <td>
                                @if($fee->status == 'Paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">No fee records found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-dark text-white mb-3">
            <div class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-comment-dots me-2 accent"></i>Recent Complaints</h5>
                <a href="{{ route('student.complaints.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="card-body">
                @forelse($recentComplaints as $complaint)
                <div class="border-bottom border-secondary pb-2 mb-2">
                    <strong>{{ $complaint->title }}</strong>
                    <br>
                    <small class="text-muted">{{ date('d M Y', strtotime($complaint->created_at)) }}</small>
                    <span class="badge {{ $complaint->status == 'Pending' ? 'bg-warning' : ($complaint->status == 'In Progress' ? 'bg-info' : 'bg-success') }} ms-2">
                        {{ $complaint->status }}
                    </span>
                </div>
                @empty
                <p class="text-muted mb-0">No complaints submitted yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-dark text-white">
            <div class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-bullhorn me-2 accent"></i>Latest Notices</h5>
                <a href="{{ route('student.notices.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="card-body">
                @forelse($latestNotices as $notice)
                <div class="border-bottom border-secondary pb-2 mb-2">
                    <strong class="accent">{{ $notice->title }}</strong>
                    <p class="mb-1 small">{{ \Illuminate\Support\Str::limit($notice->content, 80) }}</p>
                    <small class="text-muted">{{ date('d M Y', strtotime($notice->created_at)) }}</small>
                </div>
                @empty
                <p class="text-muted mb-0">No notices available.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif
@endsection
