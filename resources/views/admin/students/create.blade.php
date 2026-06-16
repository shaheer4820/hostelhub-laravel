@extends('layouts.admin')

@section('title', 'Add Student')

@section('content')
<div style="background:#1F1F1F; border-radius:16px; border:1px solid #2a2a2a; padding:25px;">
    <h2 style="color:white; margin-bottom:20px;">Add New Student</h2>
    
    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <div>
                <label class="form-label">Full Name *</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div>
                <label class="form-label">Father's Name *</label>
                <input type="text" name="father_name" class="form-control" required>
            </div>
            <div>
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div>
                <label class="form-label">CNIC</label>
                <input type="text" name="cnic" class="form-control">
            </div>
            <div>
                <label class="form-label">Phone *</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div>
                <label class="form-label">Admission Date *</label>
                <input type="date" name="admission_date" class="form-control" required>
            </div>
            <div>
                <label class="form-label">Assign Room</label>
                <select name="room_id" class="form-control">
                    <option value="">-- No Room --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->room_number }} ({{ $room->capacity - $room->occupied }} seats available)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"></textarea>
            </div>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn-acc">Save Student</button>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<style>
    .form-label { color: #a0a0a0; margin-bottom: 5px; display: block; }
    .form-control, .form-select {
        background: #2a2a2a; border: 1px solid #3a3a3a; color: white;
        padding: 10px; width: 100%; border-radius: 8px;
    }
    .btn-acc { background: #00C896; color: #0F0F0F; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
    .btn-secondary { background: #2a2a2a; color: white; padding: 10px 20px; border: 1px solid #3a3a3a; border-radius: 8px; text-decoration: none; margin-left: 10px; }
</style>
@endsection