@extends('layouts.admin')

@section('title', 'Post Notice')

@section('content')
<h2 class="text-white mb-4">Post New Notice</h2>

<div class="card bg-dark text-white">
    <div class="card-body">
        <form action="{{ route('admin.notices.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted">Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted">Content *</label>
                <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-accent">Post Notice</button>
            <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
