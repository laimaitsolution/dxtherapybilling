@extends('layouts.app')

@section('title', 'Doctors')
@section('page-title', 'Doctors')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Doctor
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->id }}</td>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->designation ?? 'N/A' }}</td>
                            <td>{{ $doctor->mobile ?? 'N/A' }}</td>
                            <td>{{ $doctor->email ?? 'N/A' }}</td>
                            <td>
                                @if($doctor->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No doctors found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $doctors->links() }}
    </div>
</div>
@endsection

