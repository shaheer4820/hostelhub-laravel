@extends('layouts.admin')

@section('title', 'Edit Fee')

@section('content')
<div class="card bg-dark text-white">
    <div class="card-header">
        <h4>Edit Fee Record</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.fees.update', $fee->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Student *</label>
                    <select name="student_id" class="form-control bg-dark text-white" required>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ $fee->student_id == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->student_id }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Amount *</label>
                    <input type="number" name="amount" class="form-control bg-dark text-white" step="0.01" value="{{ $fee->amount }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Month *</label>
                    <select name="month" class="form-control bg-dark text-white" required>
                        <option {{ $fee->month == 'January' ? 'selected' : '' }}>January</option>
                        <option {{ $fee->month == 'February' ? 'selected' : '' }}>February</option>
                        <option {{ $fee->month == 'March' ? 'selected' : '' }}>March</option>
                        <option {{ $fee->month == 'April' ? 'selected' : '' }}>April</option>
                        <option {{ $fee->month == 'May' ? 'selected' : '' }}>May</option>
                        <option {{ $fee->month == 'June' ? 'selected' : '' }}>June</option>
                        <option {{ $fee->month == 'July' ? 'selected' : '' }}>July</option>
                        <option {{ $fee->month == 'August' ? 'selected' : '' }}>August</option>
                        <option {{ $fee->month == 'September' ? 'selected' : '' }}>September</option>
                        <option {{ $fee->month == 'October' ? 'selected' : '' }}>October</option>
                        <option {{ $fee->month == 'November' ? 'selected' : '' }}>November</option>
                        <option {{ $fee->month == 'December' ? 'selected' : '' }}>December</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Year *</label>
                    <input type="number" name="year" class="form-control bg-dark text-white" value="{{ $fee->year }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Due Date *</label>
                    <input type="date" name="due_date" class="form-control bg-dark text-white" value="{{ $fee->due_date }}" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label>Status *</label>
                    <select name="status" class="form-control bg-dark text-white" required>
                        <option value="Unpaid" {{ $fee->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="Paid" {{ $fee->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection