@extends('layouts.student')

@section('title', 'Notices')

@section('content')
<h2 class="mb-4">Notice Board</h2>

<div class="row">
    @forelse($notices as $notice)
    <div class="col-12 mb-3">
        <div class="card card-dark text-white">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start mb-2">
                    <h5 class="accent mb-1">{{ $notice->title }}</h5>
                    <small class="text-muted">{{ date('d M Y, h:i A', strtotime($notice->created_at)) }}</small>
                </div>
                <p class="mb-2">{{ $notice->content }}</p>
                <small class="text-muted"><i class="fas fa-user me-1"></i>Posted by {{ $notice->posted_by ?? 'Admin' }}</small>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card card-dark text-white">
            <div class="card-body text-center text-muted">No notices available at the moment.</div>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-3">{{ $notices->links() }}</div>
@endsection
