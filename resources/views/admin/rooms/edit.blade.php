@extends('layouts.admin')

@section('title', 'Edit Room')

@section('content')
<div class="card bg-dark text-white">
    <div class="card-header">
        <h4>Edit Room</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Room Number *</label>
                    <input type="text" name="room_number" class="form-control bg-dark text-white" value="{{ $room->room_number }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Floor *</label>
                    <input type="number" name="floor" class="form-control bg-dark text-white" value="{{ $room->floor }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Capacity *</label>
                    <input type="number" name="capacity" class="form-control bg-dark text-white" min="1" value="{{ $room->capacity }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Monthly Rent *</label>
                    <input type="number" name="rent" class="form-control bg-dark text-white" step="0.01" value="{{ $room->rent }}" required>
                </div>
            </div>
            
            <div class="alert alert-info">
                <strong>Current Status:</strong> {{ $room->status }} ({{ $room->occupied }}/{{ $room->capacity }} occupied)
            </div>
            
            <button type="submit" class="btn btn-primary">Update Room</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection