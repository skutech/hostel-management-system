@extends('layouts.bootstrap')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="display-6">Welcome, {{ $student->name }}</h2>
                <p class="text-muted">Matric No: {{ $student->matric_no }} | Department: {{ $student->department }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold">Hostel Allocation Status</h5>
                    </div>
                    <div class="card-body py-4">
                        @if($allocation)
                            <div class="text-center">
                                <div class="display-1 text-success mb-3"><i class="fas fa-check-circle"></i></div>
                                <h3 class="fw-bold text-success">Assigned</h3>
                                <div class="mt-4 p-4 bg-light rounded shadow-sm">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <p class="text-muted mb-1 small">Hostel Name</p>
                                            <h4 class="mb-0">{{ $allocation->hostel->name }}</h4>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="text-muted mb-1 small">Room Number</p>
                                            <h4 class="mb-0">{{ $allocation->room->room_number }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($application)
                            <div class="text-center py-5">
                                <div class="display-1 text-warning mb-3"><i class="fas fa-clock"></i></div>
                                <h3>Pending</h3>
                                <p class="text-muted">Your application has been received and is awaiting manual allocation by
                                    the admin.</p>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="display-1 text-secondary mb-3"><i class="fas fa-exclamation-circle"></i></div>
                                <h3>Not Assigned</h3>
                                <p class="text-muted mb-4">You have not applied for hostel accommodation yet.</p>
                                <form action="{{ route('student.apply') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">Apply for
                                        Accommodation</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-primary text-white mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold">My Profile</h5>
                        <hr class="bg-white">
                        <div class="mb-2"><strong>Matric No:</strong> {{ $student->matric_no }}</div>
                        <div class="mb-2"><strong>Gender:</strong> {{ $student->gender }}</div>
                        <div class="mb-2"><strong>Dept:</strong> {{ $student->department }}</div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold">Important Note</h5>
                        <p class="small text-muted mb-0">
                            Hostel allocation is done manually by the administrative office.
                            Please ensure your profile information is correct before applying.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection