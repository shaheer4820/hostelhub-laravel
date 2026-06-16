@extends('layouts.admin')

@section('title', 'Add Visitor')

@section('content')
<h2 class="text-white mb-4">Add Visitor</h2>

<div class="card bg-dark text-white">
    <div class="card-body">
        <form action="{{ route('admin.visitors.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted">Student *</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->student_id }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Visitor Name *</label>
                    <input type="text" name="visitor_name" class="form-control" value="{{ old('visitor_name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Relation *</label>
                    <input type="text" name="relation" class="form-control" value="{{ old('relation') }}" placeholder="Father, Mother, Friend..." required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted">Phone *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Visit Date *</label>
                    <input type="date" name="visit_date" class="form-control" value="{{ old('visit_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Entry Time *</label>
                    <input type="time" name="entry_time" class="form-control" value="{{ old('entry_time') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted">Exit Time</label>
                    <input type="time" name="exit_time" class="form-control" value="{{ old('exit_time') }}">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-accent">Save Visitor</button>
                <a href="{{ route('admin.visitors.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
