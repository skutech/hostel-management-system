@extends('layouts.bootstrap')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card my-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Student Login</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('student.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="matric_no" class="form-label">Matric Number</label>
                            <input type="text" name="matric_no" id="matric_no"
                                class="form-control @error('matric_no') is-invalid @enderror" value="{{ old('matric_no') }}"
                                required autofocus>
                            @error('matric_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary shadow-sm">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <span>New student? <a href="{{ route('student.register') }}">Register here</a></span>
                </div>
            </div>
        </div>
    </div>
@endsection