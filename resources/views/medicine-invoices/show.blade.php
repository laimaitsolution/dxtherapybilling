@extends('layouts.app')

@section('title', 'Medicine Invoice Details')
@section('page-title')
Invoice #{{ $medicineInvoice->invoice_number }}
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
                        <p><strong>Invoice Number:</strong> {{ $medicineInvoice->invoice_number }}</p>
                        <p><strong>Customer:</strong> {{ $medicineInvoice->customer->name }}</p>
                        <p><strong>Mobile:</strong> {{ $medicineInvoice->customer->mobile }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Date:</strong> {{ $medicineInvoice->created_at->format('d M Y') }}</p>
                        <p><strong>Doctor:</strong> {{ $medicineInvoice->doctor->name ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Dosage Instructions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($medicineInvoice->items as $item)
                                <tr>
                                    <td>{{ $item->medicine->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Tk. {{ number_format($item->unit_price, 2) }}</td>
                                    <td>Tk. {{ number_format($item->total_price, 2) }}</td>
                                    <td>{{ $item->dosage_instructions ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Subtotal</th>
                                <th>Tk. {{ number_format($medicineInvoice->subtotal, 2) }}</th>
                                <th></th>
                            </tr>
                            @if($medicineInvoice->discount > 0)
                            <tr>
                                <th colspan="3">Discount</th>
                                <th>-Tk. {{ number_format($medicineInvoice->discount, 2) }}</th>
                                <th></th>
                            </tr>
                            @endif
                            <tr>
                                <th colspan="3">Total Amount</th>
                                <th>Tk. {{ number_format($medicineInvoice->total_amount, 2) }}</th>
                                <th></th>
                            </tr>
                            <tr>
                                <th colspan="3">Paid Amount</th>
                                <th>Tk. {{ number_format($medicineInvoice->paid_amount, 2) }}</th>
                                <th></th>
                            </tr>
                            <tr class="table-danger">
                                <th colspan="3">Due Amount</th>
                                <th>Tk. {{ number_format($medicineInvoice->due_amount, 2) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Add Payment</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('medicine-invoices.payment', $medicineInvoice) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="amount" class="form-label">Payment Amount (Tk.)</label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" max="{{ $medicineInvoice->due_amount }}" min="0.01" required>
                        <small class="text-muted">Due Amount: Tk. {{ number_format($medicineInvoice->due_amount, 2) }}</small>
                    </div>
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" {{ $medicineInvoice->due_amount <= 0 ? 'disabled' : '' }}>
                        <i class="bi bi-currency-dollar"></i> Add Payment
                    </button>
                </form>
            </div>
        </div>

        @if($medicineInvoice->payments->count() > 0)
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
                            @foreach($medicineInvoice->payments->sortByDesc('payment_date') as $payment)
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
                                <th>Tk. {{ number_format($medicineInvoice->paid_amount, 2) }}</th>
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

