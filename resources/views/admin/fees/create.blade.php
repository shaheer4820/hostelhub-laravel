@extends('layouts.admin')

@section('title', 'Add Fee')

@section('content')
<div class="card bg-dark text-white">
    <div class="card-header">
        <h4>Add Fee Record</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.fees.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Student *</label>
                    <select name="student_id" class="form-control bg-dark text-white" required>
                        <option value="">Select Student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->student_id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Amount *</label>
                    <input type="number" name="amount" class="form-control bg-dark text-white" step="0.01" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Month *</label>
                    <select name="month" class="form-control bg-dark text-white" required>
                        <option>January</option><option>February</option><option>March</option>
                        <option>April</option><option>May</option><option>June</option>
                        <option>July</option><option>August</option><option>September</option>
                        <option>October</option><option>November</option><option>December</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Year *</label>
                    <input type="number" name="year" class="form-control bg-dark text-white" value="{{ date('Y') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" class="form-control bg-dark text-white" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label>Status *</label>
                    <select name="status" class="form-control bg-dark text-white" required>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection