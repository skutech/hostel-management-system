@extends('layouts.bootstrap')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Rooms</h2>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary shadow-sm"><i class="fas fa-plus me-1"></i> Add
            Room</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Room Number</th>
                            <th>Hostel</th>
                            <th>Capacity</th>
                            <th>Occupancy</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $room)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $room->room_number }}</td>
                                <td>{{ $room->hostel->name }} ({{ $room->hostel->gender }})</td>
                                <td>{{ $room->capacity }}</td>
                                <td>
                                    <div class="progress" style="height: 10px; min-width: 100px;">
                                        @php $percent = ($room->occupied / $room->capacity) * 100; @endphp
                                        <div class="progress-bar {{ $percent >= 100 ? 'bg-danger' : 'bg-success' }}"
                                            role="progressbar" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $room->occupied }} / {{ $room->capacity }} students</small>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this room?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No rooms found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection