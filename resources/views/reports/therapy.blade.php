@extends('layouts.app')

@section('title', 'Therapy Reports')
@section('page-title', 'Therapy Reports')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.therapy') }}" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDateFormatted ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDateFormatted ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label for="type" class="form-label">Report Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="daily" {{ $type == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="monthly" {{ $type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Generate Report
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Therapy Report ({{ $type == 'daily' ? 'Daily' : 'Monthly' }})</h5>
    </div>
    <div class="card-body">
        @if($invoices->count() > 0)
            @foreach($invoices as $period => $periodInvoices)
                <h6 class="mt-3">{{ $period }}</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Customer</th>
                                <th>Therapies</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($periodInvoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->invoice_number }}</td>
                                    <td>{{ $invoice->customer->name }}</td>
                                    <td>{{ $invoice->items->count() }}</td>
                                    <td>Tk. {{ number_format($invoice->total_amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th colspan="3">Total for {{ $period }}</th>
                                <th>Tk. {{ number_format($periodInvoices->sum('total_amount'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endforeach
        @else
            <p class="text-muted">No invoices found for the selected period</p>
        @endif
    </div>
</div>
@endsection

