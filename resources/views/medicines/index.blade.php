@extends('layouts.app')

@section('title', 'Medicines')
@section('page-title', 'Medicines')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('medicines.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Medicine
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
                        <th>Company</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $medicine)
                        <tr class="{{ $medicine->isExpired() ? 'table-danger' : ($medicine->isLowStock() ? 'table-warning' : '') }}">
                            <td>{{ $medicine->id }}</td>
                            <td>{{ $medicine->name }}</td>
                            <td>{{ $medicine->company_name ?? 'N/A' }}</td>
                            <td>Tk. {{ number_format($medicine->price, 2) }}</td>
                            <td>
                                <span class="{{ $medicine->isLowStock() ? 'text-danger fw-bold' : '' }}">
                                    {{ $medicine->stock_quantity }}
                                </span>
                            </td>
                            <td>
                                <span class="{{ $medicine->isExpired() ? 'text-danger fw-bold' : ($medicine->isNearExpiry() ? 'text-warning' : '') }}">
                                    {{ $medicine->expiry_date->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                @if($medicine->isExpired())
                                    <span class="badge badge-expired">Expired</span>
                                @elseif($medicine->isNearExpiry())
                                    <span class="badge badge-near-expiry">Near Expiry</span>
                                @elseif($medicine->isLowStock())
                                    <span class="badge badge-low-stock">Low Stock</span>
                                @else
                                    <span class="badge bg-success">OK</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
                            <td colspan="8" class="text-center">No medicines found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $medicines->links() }}
    </div>
</div>
@endsection

