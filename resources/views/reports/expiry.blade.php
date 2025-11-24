@extends('layouts.app')

@section('title', 'Expiry Reports')
@section('page-title', 'Medicine Expiry Report')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Expired Medicines</h5>
            </div>
            <div class="card-body">
                @if($expired->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Company</th>
                                    <th>Stock</th>
                                    <th>Expiry Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expired as $medicine)
                                    <tr class="table-danger">
                                        <td>{{ $medicine->name }}</td>
                                        <td>{{ $medicine->company_name ?? 'N/A' }}</td>
                                        <td>{{ $medicine->stock_quantity }}</td>
                                        <td class="text-danger fw-bold">{{ $medicine->expiry_date->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No expired medicines</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Near Expiry Medicines (30 days)</h5>
            </div>
            <div class="card-body">
                @if($nearExpiry->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Company</th>
                                    <th>Stock</th>
                                    <th>Expiry Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nearExpiry as $medicine)
                                    <tr class="table-warning">
                                        <td>{{ $medicine->name }}</td>
                                        <td>{{ $medicine->company_name ?? 'N/A' }}</td>
                                        <td>{{ $medicine->stock_quantity }}</td>
                                        <td class="text-warning fw-bold">{{ $medicine->expiry_date->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No medicines near expiry</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

