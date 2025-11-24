@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-heart fs-1 text-primary mb-3"></i>
                <h5>Therapy Reports</h5>
                <a href="{{ route('reports.therapy') }}" class="btn btn-primary">
                    View Reports
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-graph-up fs-1 text-success mb-3"></i>
                <h5>Sales Reports</h5>
                <a href="{{ route('reports.sales') }}" class="btn btn-success">
                    View Reports
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-currency-dollar fs-1 text-warning mb-3"></i>
                <h5>Due Reports</h5>
                <a href="{{ route('reports.dues') }}" class="btn btn-warning">
                    View Reports
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-calendar-x fs-1 text-danger mb-3"></i>
                <h5>Expiry Reports</h5>
                <a href="{{ route('reports.expiry') }}" class="btn btn-danger">
                    View Reports
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

