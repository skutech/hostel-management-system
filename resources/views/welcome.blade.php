@extends('layouts.bootstrap')

@section('content')
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-8 text-center">
            <div class="mb-4 display-1 text-primary">
                <i class="fas fa-hotel"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">Hostel Allocation System</h1>
            <p class="lead text-muted mb-5">Seamlessly manage and apply for student accommodation with ease.</p>

            <div class="row justify-content-center g-4">
                <div class="col-md-5">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3 text-success display-5"><i class="fas fa-user-graduate"></i></div>
                            <h4 class="fw-bold">For Students</h4>
                            <p class="text-muted small mb-4">Apply for a room and check your allocation status in real-time.
                            </p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('student.login') }}" class="btn btn-success">Student Portal</a>
                                <a href="{{ route('student.register') }}" class="btn btn-link text-success">Create
                                    Account</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3 text-primary display-5"><i class="fas fa-user-shield"></i></div>
                            <h4 class="fw-bold">For Administrators</h4>
                            <p class="text-muted small mb-4">Manage hostels, rooms, and process student applications
                                manually.</p>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary">Admin Portal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-lift {
            transition: transform 0.2s;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection