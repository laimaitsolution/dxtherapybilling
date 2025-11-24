@extends('layouts.app')

@section('title', 'Due Reports')
@section('page-title', 'Due Collection Report')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pending Dues</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Total Pending Dues: Tk. {{ number_format($totalDues, 2) }}</strong>
        </div>

        <h6 class="mt-4">Therapy Invoices</h6>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($therapyDues as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>Tk. {{ number_format($invoice->total_amount, 2) }}</td>
                            <td>Tk. {{ number_format($invoice->paid_amount, 2) }}</td>
                            <td class="text-danger fw-bold">Tk. {{ number_format($invoice->due_amount, 2) }}</td>
                            <td>{{ $invoice->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No pending dues from therapy invoices</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h6 class="mt-4">Medicine Invoices</h6>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicineDues as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>Tk. {{ number_format($invoice->total_amount, 2) }}</td>
                            <td>Tk. {{ number_format($invoice->paid_amount, 2) }}</td>
                            <td class="text-danger fw-bold">Tk. {{ number_format($invoice->due_amount, 2) }}</td>
                            <td>{{ $invoice->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No pending dues from medicine invoices</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

