@extends('layouts.admin')

@section('title', 'Students')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="color:white;">Students</h1>
    <a href="{{ route('admin.students.create') }}" class="btn-acc" style="background:#00C896; color:#0F0F0F; padding:10px 20px; border-radius:8px; text-decoration:none;">
        + Add Student
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="background:rgba(0,200,150,0.1); border:1px solid #00C896; color:#00C896; padding:12px; border-radius:8px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

<div style="background:#1F1F1F; border-radius:16px; border:1px solid #2a2a2a; overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Student ID</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Name</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Father Name</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Phone</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Room</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Status</th>
                    <th style="padding:12px; text-align:left; background:#00C896; color:#0F0F0F;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">{{ $student->student_id }}</td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">{{ $student->full_name }}</td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">{{ $student->father_name }}</td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">{{ $student->phone }}</td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">{{ $student->room->room_number ?? 'Not Assigned' }}</td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">
                        <span style="background:#00C896; color:#0F0F0F; padding:4px 12px; border-radius:20px; font-size:12px;">{{ $student->status }}</span>
                    </td>
                    <td style="padding:12px; border-bottom:1px solid #2a2a2a; color:#e0e0e0;">
                        <a href="{{ route('admin.students.edit', $student->id) }}" style="background:#4B8EF1; color:white; padding:4px 12px; border-radius:6px; text-decoration:none; margin-right:5px;">Edit</a>
                        <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this student?')" style="background:#f87171; color:white; padding:4px 12px; border-radius:6px; border:none; cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:40px; text-align:center; color:#71717A;">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:20px;">
    {{ $students->links() }}
</div>
@endsection