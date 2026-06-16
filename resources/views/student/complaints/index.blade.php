@extends('layouts.student')

@section('title', 'My Complaints')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card bg-dark text-white">
            <div class="card-header">
                <h4>Submit New Complaint</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('student.complaints.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control bg-dark text-white" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control bg-dark text-white" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Complaint</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card bg-dark text-white">
            <div class="card-header">
                <h4>My Complaint History</h4>
            </div>
            <div class="card-body">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr><th>Title</th><th>Description</th><th>Status</th><th>Date</th><th>Admin Reply</th></tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($complaint->description, 50) }}</td>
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
                            <td>{{ $complaint->admin_reply ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">No complaints found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection