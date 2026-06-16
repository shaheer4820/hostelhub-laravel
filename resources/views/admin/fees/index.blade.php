@extends('layouts.admin')

@section('title', 'Fees')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-white">Fee Management</h1>
    <a href="{{ route('admin.fees.create') }}" class="btn btn-success">+ Add Fee</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card bg-dark text-white">
    <div class="card-body">
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>Student</th><th>Amount</th><th>Month</th><th>Year</th>
                    <th>Due Date</th><th>Status</th><th>Payment Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fees as $fee)
                <tr>
                    <td>{{ $fee->student->full_name ?? 'N/A' }}<br><small>{{ $fee->student->student_id ?? '' }}</small></td>
                    <td>₹{{ number_format($fee->amount, 2) }}</td>
                    <td>{{ $fee->month }}</td>
                    <td>{{ $fee->year }}</td>
                    <td>{{ date('d M Y', strtotime($fee->due_date)) }}</td>
                    <td>
                        @if($fee->status == 'Paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-danger">Unpaid</span>
                        @endif
                    </td>
                    <td>{{ $fee->payment_date ? date('d M Y', strtotime($fee->payment_date)) : '-' }}</td>
                    <td>
                        <a href="{{ route('admin.fees.edit', $fee->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.fees.destroy', $fee->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No fee records found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $fees->links() }}
    </div>
</div>
@endsection