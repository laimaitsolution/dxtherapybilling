@extends('layouts.app')

@section('title', 'Therapies')
@section('page-title', 'Therapies')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('therapies.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Therapy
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
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($therapies as $therapy)
                        <tr>
                            <td>{{ $therapy->id }}</td>
                            <td>{{ $therapy->name }}</td>
                            <td>Tk. {{ number_format($therapy->price, 2) }}</td>
                            <td>{{ $therapy->duration_minutes }} min</td>
                            <td>
                                @if($therapy->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('therapies.edit', $therapy) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('therapies.destroy', $therapy) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
                            <td colspan="6" class="text-center">No therapies found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $therapies->links() }}
    </div>
</div>
@endsection

