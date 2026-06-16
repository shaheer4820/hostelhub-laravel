@extends('layouts.admin')

@section('title', 'Add Room')

@section('content')
<div class="card bg-dark text-white">
    <div class="card-header">
        <h4>Add New Room</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.rooms.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Room Number *</label>
                    <input type="text" name="room_number" class="form-control bg-dark text-white" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Floor *</label>
                    <input type="number" name="floor" class="form-control bg-dark text-white" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Capacity *</label>
                    <input type="number" name="capacity" class="form-control bg-dark text-white" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Monthly Rent *</label>
                    <input type="number" name="rent" class="form-control bg-dark text-white" step="0.01" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">Save Room</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection