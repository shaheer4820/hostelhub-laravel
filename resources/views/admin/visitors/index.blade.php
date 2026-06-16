@extends('layouts.admin')

@section('title', 'Visitors')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <h1 class="text-white mb-0">Visitor Management</h1>
    <a href="{{ route('admin.visitors.create') }}" class="btn btn-accent">+ Add Visitor</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card bg-dark text-white mb-4">
    <div class="card-body">
        <form action="{{ route('admin.visitors.index') }}" method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Search by visitor name, phone, relation, or student..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-accent">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card bg-dark text-white">
    <div class="card-body table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Visitor Name</th>
                    <th>Relation</th>
                    <th>Phone</th>
                    <th>Visit Date</th>
                    <th>Entry</th>
                    <th>Exit</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                <tr>
                    <td>
                        {{ $visitor->student->full_name ?? 'N/A' }}
                        <br><small class="text-muted">{{ $visitor->student->student_id ?? '' }}</small>
                    </td>
                    <td>{{ $visitor->visitor_name }}</td>
                    <td>{{ $visitor->relation }}</td>
                    <td>{{ $visitor->phone }}</td>
                    <td>{{ date('d M Y', strtotime($visitor->visit_date)) }}</td>
                    <td>{{ date('h:i A', strtotime($visitor->entry_time)) }}</td>
                    <td>{{ $visitor->exit_time ? date('h:i A', strtotime($visitor->exit_time)) : '-' }}</td>
                    <td>
                        <a href="{{ route('admin.visitors.edit', $visitor->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.visitors.destroy', $visitor->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this visitor record?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No visitors found</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $visitors->links() }}</div>
    </div>
</div>
@endsection
