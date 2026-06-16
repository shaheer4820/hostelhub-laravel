@extends('layouts.admin')

@section('title', 'Edit Visitor')

@section('content')
<h2 class="text-white mb-4">Edit Visitor</h2>

<div class="card bg-dark text-white">
    <div class="card-body">
        <form action="{{ route('admin.visitors.update', $visitor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Student *</label>
                    <select name="student_id" class="form-select" required>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ $visitor->student_id == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->student_id }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Visitor Name *</label>
                    <input type="text" name="visitor_name" class="form-control" value="{{ old('visitor_name', $visitor->visitor_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Relation *</label>
                    <input type="text" name="relation" class="form-control" value="{{ old('relation', $visitor->relation) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Phone *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $visitor->phone) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Visit Date *</label>
                    <input type="date" name="visit_date" class="form-control" value="{{ old('visit_date', $visitor->visit_date) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Entry Time *</label>
                    <input type="time" name="entry_time" class="form-control" value="{{ old('entry_time', $visitor->entry_time) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Exit Time</label>
                    <input type="time" name="exit_time" class="form-control" value="{{ old('exit_time', $visitor->exit_time) }}">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-accent">Update Visitor</button>
                <a href="{{ route('admin.visitors.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
