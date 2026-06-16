@extends('layouts.admin')

@section('title', 'Notices')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <h1 class="text-white mb-0">Notice Board</h1>
    <a href="{{ route('admin.notices.create') }}" class="btn btn-accent">+ Post Notice</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card bg-dark text-white">
    <div class="card-body table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Posted By</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notices as $notice)
                <tr>
                    <td>{{ $notice->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($notice->content, 80) }}</td>
                    <td>{{ $notice->posted_by ?? 'Admin' }}</td>
                    <td>{{ date('d M Y', strtotime($notice->created_at)) }}</td>
                    <td>
                        <a href="{{ route('admin.notices.edit', $notice->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this notice?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No notices found</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $notices->links() }}</div>
    </div>
</div>
@endsection
