@extends('layouts.bootstrap')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Hostels</h2>
        <a href="{{ route('hostels.create') }}" class="btn btn-primary shadow-sm"><i class="fas fa-plus me-1"></i> Add
            Hostel</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hostels as $hostel)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $hostel->name }}</td>
                                <td>
                                    <span class="badge {{ $hostel->gender == 'Male' ? 'bg-info' : 'bg-danger' }}">
                                        {{ $hostel->gender }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('hostels.edit', $hostel) }}" class="btn btn-sm btn-outline-primary"><i
                                            class="fas fa-edit"></i></a>
                                    <form action="{{ route('hostels.destroy', $hostel) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this hostel?')"><i
                                                class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No hostels found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection