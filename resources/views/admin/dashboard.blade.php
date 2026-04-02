@extends('layouts.bootstrap')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="display-6 fw-bold">Admin Dashboard</h2>
                <p class="text-muted">Welcome back, Admin. Manage hostels and student allocations here.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.applications') }}" class="btn btn-primary shadow-sm">
                    <i class="fas fa-tasks me-1"></i> Process Applications
                </a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card bg-white h-100 border-start border-primary border-4 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Total Rooms</div>
                        <div class="h2 fw-bold mb-0">{{ $totalRooms }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-white h-100 border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Available Rooms</div>
                        <div class="h2 fw-bold mb-0">{{ $availableRooms }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-white h-100 border-start border-danger border-4 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Full Rooms</div>
                        <div class="h2 fw-bold mb-0">{{ $fullRooms }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-white h-100 border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Total Hostels</div>
                        <div class="h2 fw-bold mb-0">{{ $totalHostels }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('hostels.index') }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-building me-3 text-primary"></i>Manage Hostels</span>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                            <a href="{{ route('rooms.index') }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-door-open me-3 text-success"></i>Manage Rooms</span>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                            <a href="{{ route('admin.applications') }}"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-clipboard-list me-3 text-warning"></i>Allocation Center</span>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0 bg-dark text-white">
                    <div class="card-body d-flex flex-column justify-content-center text-center p-5">
                        <h3 class="fw-bold mb-3">System Statistics</h3>
                        <p class="lead mb-4">Currently tracking <strong>{{ $totalAllocations }}</strong> assigned students
                            across all hostels.</p>
                        <div class="d-grid gap-2 col-8 mx-auto">
                            <a href="{{ route('hostels.create') }}" class="btn btn-outline-light">Add New Hostel</a>
                            <a href="{{ route('rooms.create') }}" class="btn btn-outline-light">Add New Room</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection