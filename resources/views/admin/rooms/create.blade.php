@extends('layouts.bootstrap')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Add New Room</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('rooms.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="hostel_id" class="form-label">Hostel</label>
                            <select name="hostel_id" id="hostel_id"
                                class="form-select @error('hostel_id') is-invalid @enderror" required>
                                <option value="" disabled selected>Select Hostel</option>
                                @foreach($hostels as $hostel)
                                    <option value="{{ $hostel->id }}">{{ $hostel->name }} ({{ $hostel->gender }})</option>
                                @endforeach
                            </select>
                            @error('hostel_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="room_number" class="form-label">Room Number</label>
                            <input type="text" name="room_number" id="room_number"
                                class="form-control @error('room_number') is-invalid @enderror" required
                                placeholder="e.g. Room 101">
                            @error('room_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="capacity" class="form-label">Capacity</label>
                            <input type="number" name="capacity" id="capacity"
                                class="form-control @error('capacity') is-invalid @enderror" value="3" required min="1">
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 text-end">
                            <a href="{{ route('rooms.index') }}" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Create Room</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection