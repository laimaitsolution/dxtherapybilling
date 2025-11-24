@extends('layouts.app')

@section('title', 'Therapy Invoices')
@section('page-title', 'Therapy Invoices')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('therapy-invoices.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Invoice
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Doctor</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->doctor->name ?? 'N/A' }}</td>
                            <td>Tk. {{ number_format($invoice->total_amount, 2) }}</td>
                            <td>Tk. {{ number_format($invoice->paid_amount, 2) }}</td>
                            <td class="{{ $invoice->due_amount > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                Tk. {{ number_format($invoice->due_amount, 2) }}
                            </td>
                            <td>
                                @if($invoice->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>{{ $invoice->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('therapy-invoices.show', $invoice) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No invoices found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $invoices->links() }}
    </div>
</div>
@endsection

