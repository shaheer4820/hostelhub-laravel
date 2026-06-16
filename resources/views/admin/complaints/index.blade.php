@extends('layouts.admin')

@section('title', 'Complaints')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-white">Complaint Management</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card bg-dark text-white">
    <div class="card-body">
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Admin Reply</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $complaint)
                <tr>
                    <td>{{ $complaint->student->full_name ?? 'N/A' }}</td>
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
                    <td>{{ \Illuminate\Support\Str::limit($complaint->admin_reply, 30) ?? '-' }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal{{ $complaint->id }}">Reply</button>
                        <form action="{{ route('admin.complaints.destroy', $complaint->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No complaints found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $complaints->links() }}
    </div>
</div>

@foreach($complaints as $complaint)
<!-- Reply Modal -->
<div class="modal fade" id="replyModal{{ $complaint->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form action="{{ route('admin.complaints.update', $complaint->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Reply to Complaint</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control bg-dark text-white">
                            <option value="Pending" {{ $complaint->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ $complaint->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Admin Reply</label>
                        <textarea name="admin_reply" class="form-control bg-dark text-white" rows="3">{{ $complaint->admin_reply }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Reply</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection