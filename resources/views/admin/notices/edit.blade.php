@extends('layouts.admin')

@section('title', 'Edit Notice')

@section('content')
<h2 class="text-white mb-4">Edit Notice</h2>

<div class="card bg-dark text-white">
    <div class="card-body">
        <form action="{{ route('admin.notices.update', $notice->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label text-muted">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $notice->title) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted">Content *</label>
                <textarea name="content" class="form-control" rows="6" required>{{ old('content', $notice->content) }}</textarea>
            </div>
            <button type="submit" class="btn btn-accent">Update Notice</button>
            <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
