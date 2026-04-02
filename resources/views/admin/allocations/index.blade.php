@extends('layouts.bootstrap')

@section('content')
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Allocation Center</h2>
            <p class="text-muted">Process applications and manage student assignments.</p>
        </div>
    </div>

    <div class="row">
        <!-- Pending Applications -->
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-hourglass-half me-2 text-warning"></i>Pending Applications
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Student</th>
                                    <th>Gender</th>
                                    <th>Dept</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $app)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold">{{ $app->student->name }}</div>
                                            <small class="text-muted">{{ $app->student->matric_no }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ $app->student->gender == 'Male' ? 'bg-info' : 'bg-danger' }}">
                                                {{ $app->student->gender }}
                                            </span>
                                        </td>
                                        <td>{{ $app->student->department }}</td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#allocateModal{{ $app->id }}">
                                                Allocate
                                            </button>

                                            <!-- Allocate Modal -->
                                            <div class="modal fade" id="allocateModal{{ $app->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Allocate {{ $app->student->name }}</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <form action="{{ route('admin.allocate') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="application_id" value="{{ $app->id }}">
                                                            <div class="modal-body text-start">
                                                                <div class="alert alert-info py-2">
                                                                    <small><i class="fas fa-info-circle me-1"></i> Student is
                                                                        <strong>{{ $app->student->gender }}</strong>. Only
                                                                        matching hostels will be shown.</small>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Available Rooms</label>
                                                                    <select name="room_id" class="form-select" required>
                                                                        <option value="" disabled selected>Choose a room...
                                                                        </option>
                                                                        @foreach($rooms as $room)
                                                                            @if($room->hostel->gender == $app->student->gender && $room->occupied < $room->capacity)
                                                                                <option value="{{ $room->id }}">
                                                                                    {{ $room->hostel->name }} - {{ $room->room_number }}
                                                                                    ({{ $room->occupied }}/{{ $room->capacity }}
                                                                                    occupied)
                                                                                </option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Confirm
                                                                    Allocation</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No pending applications.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats and Recent Allocations -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-check-circle me-2 text-success"></i>Recent Allocations</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($allocations->take(10) as $alloc)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">{{ $alloc->student->name }}</div>
                                        <small class="text-muted">{{ $alloc->hostel->name }} -
                                            {{ $alloc->room->room_number }}</small>
                                    </div>
                                    <span class="small text-muted">{{ $alloc->allocated_at->format('M d, H:i') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-muted">No allocations yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection