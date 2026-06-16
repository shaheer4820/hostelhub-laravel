@extends('layouts.admin')

@section('title', 'Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="text-white">Rooms</h1>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-success">+ Add Room</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card bg-dark text-white">
    <div class="card-body">
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Floor</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Available</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->floor }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ $room->occupied }}</td>
                    <td>{{ $room->capacity - $room->occupied }}</td>
                    <td>₹{{ number_format($room->rent, 2) }}</td>
                    <td>
                        @if($room->status == 'Available')
                            <span class="badge bg-success">Available</span>
                        @elseif($room->status == 'Full')
                            <span class="badge bg-danger">Full</span>
                        @else
                            <span class="badge bg-warning">{{ $room->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this room?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="8" class="text-center">No rooms found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $rooms->links() }}
    </div>
</div>
@endsection