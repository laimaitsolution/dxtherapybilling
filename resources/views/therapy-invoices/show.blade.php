@extends('layouts.app')

@section('title', 'Therapy Invoice Details')
@section('page-title')
Invoice #{{ $therapyInvoice->invoice_number }}
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Invoice Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Invoice Number:</strong> {{ $therapyInvoice->invoice_number }}</p>
                        <p><strong>Customer:</strong> {{ $therapyInvoice->customer->name }}</p>
                        <p><strong>Mobile:</strong> {{ $therapyInvoice->customer->mobile }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date:</strong> {{ $therapyInvoice->created_at->format('d M Y') }}</p>
                        <p><strong>Doctor:</strong> {{ $therapyInvoice->doctor->name ?? 'N/A' }}</p>
                        <p><strong>Status:</strong> 
                            @if($therapyInvoice->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-warning">Draft</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Therapy</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($therapyInvoice->items as $item)
                                <tr>
                                    <td>{{ $item->therapy->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Tk. {{ number_format($item->unit_price, 2) }}</td>
                                    <td>Tk. {{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Subtotal</th>
                                <th>Tk. {{ number_format($therapyInvoice->subtotal, 2) }}</th>
                            </tr>
                            @if($therapyInvoice->discount > 0)
                            <tr>
                                <th colspan="3">Discount</th>
                                <th>-Tk. {{ number_format($therapyInvoice->discount, 2) }}</th>
                            </tr>
                            @endif
                            <tr>
                                <th colspan="3">Total Amount</th>
                                <th>Tk. {{ number_format($therapyInvoice->total_amount, 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3">Paid Amount</th>
                                <th>Tk. {{ number_format($therapyInvoice->paid_amount, 2) }}</th>
                            </tr>
                            <tr class="table-danger">
                                <th colspan="3">Due Amount</th>
                                <th>Tk. {{ number_format($therapyInvoice->due_amount, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        @if($therapyInvoice->status === 'draft')
        <div class="card mb-3">
            <div class="card-header bg-warning">
                <h6 class="mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('therapy-invoices.complete', $therapyInvoice) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Mark as Completed
                    </button>
                </form>
                <a href="{{ route('therapy-invoices.edit', $therapyInvoice) }}" class="btn btn-warning w-100">
                    <i class="bi bi-pencil"></i> Edit Invoice
                </a>
            </div>
        </div>
        @endif

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Add Payment</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('therapy-invoices.payment', $therapyInvoice) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="amount" class="form-label">Payment Amount (Tk.)</label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" max="{{ $therapyInvoice->due_amount }}" min="0.01" required>
                        <small class="text-muted">Due Amount: Tk. {{ number_format($therapyInvoice->due_amount, 2) }}</small>
                    </div>
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" {{ $therapyInvoice->due_amount <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-currency-dollar"></i> Add Payment
                    </button>
                </form>
            </div>
        </div>

        @if($therapyInvoice->payments->count() > 0)
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Payment History</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($therapyInvoice->payments->sortByDesc('payment_date') as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                    <td>Tk. {{ number_format($payment->amount, 2) }}</td>
                                    <td>{{ $payment->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th>Total Paid</th>
                                <th>Tk. {{ number_format($therapyInvoice->paid_amount, 2) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

