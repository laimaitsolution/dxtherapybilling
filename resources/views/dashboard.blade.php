@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Customers</h6>
                        <h2 class="mb-0">{{ $stats['total_customers'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Therapies Today</h6>
                        <h2 class="mb-0">{{ $stats['therapies_today'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-heart fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Medicines Sold Today</h6>
                        <h2 class="mb-0">{{ $stats['medicines_sold_today'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-capsule fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Pending Dues</h6>
                        <h2 class="mb-0">Tk. {{ number_format($stats['pending_dues'], 2) }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-currency-dollar fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i> Low Stock Medicines
                <span class="badge bg-light text-dark">{{ $stats['low_stock_medicines'] }}</span>
            </div>
            <div class="card-body">
                @if($lowStockMedicines->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($lowStockMedicines as $medicine)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $medicine->name }}</strong><br>
                                    <small class="text-muted">Stock: {{ $medicine->stock_quantity }}</small>
                                </div>
                                <span class="badge badge-low-stock">Low</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No low stock medicines</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-x-circle"></i> Expired Medicines
                <span class="badge bg-light text-dark">{{ $stats['expired_medicines'] }}</span>
            </div>
            <div class="card-body">
                @if($expiredMedicines->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($expiredMedicines as $medicine)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $medicine->name }}</strong><br>
                                    <small class="text-muted">Expired: {{ $medicine->expiry_date->format('d M Y') }}</small>
                                </div>
                                <span class="badge badge-expired">Expired</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No expired medicines</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-clock"></i> Near Expiry (30 days)
                <span class="badge bg-light text-dark">{{ $stats['near_expiry_medicines'] }}</span>
            </div>
            <div class="card-body">
                @if($nearExpiryMedicines->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($nearExpiryMedicines as $medicine)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $medicine->name }}</strong><br>
                                    <small class="text-muted">Expires: {{ $medicine->expiry_date->format('d M Y') }}</small>
                                </div>
                                <span class="badge badge-near-expiry">Near Expiry</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No medicines near expiry</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-currency-dollar"></i> Pending Dues</h5>
            </div>
            <div class="card-body">
                @if($pendingDues->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th>Due Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingDues->take(10) as $invoice)
                                    <tr>
                                        <td>{{ $invoice->invoice_number }}</td>
                                        <td>{{ $invoice->customer->name }}</td>
                                        <td>
                                            @if($invoice instanceof \App\Models\TherapyInvoice)
                                                <span class="badge bg-primary">Therapy</span>
                                            @else
                                                <span class="badge bg-info">Medicine</span>
                                            @endif
                                        </td>
                                        <td class="text-danger"><strong>Tk. {{ number_format($invoice->due_amount, 2) }}</strong></td>
                                        <td>{{ $invoice->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No pending dues</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

