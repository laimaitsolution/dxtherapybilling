<?php

namespace App\Http\Controllers;

use App\Models\TherapyInvoice;
use App\Models\MedicineInvoice;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function therapy(Request $request)
    {
        // Get dates from request or use defaults
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');
        $type = $request->input('type', 'daily'); // daily or monthly

        // Convert to Carbon instances
        if ($startDateInput) {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
        } else {
            $startDate = Carbon::today()->startOfMonth();
        }

        if ($endDateInput) {
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } else {
            $endDate = Carbon::today()->endOfDay();
        }

        // Query invoices with relationships
        $query = TherapyInvoice::with(['customer', 'items'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($type === 'monthly') {
            $invoices = $query->get()->groupBy(function ($invoice) {
                return $invoice->created_at->format('Y-m');
            });
        } else {
            $invoices = $query->get()->groupBy(function ($invoice) {
                return $invoice->created_at->format('Y-m-d');
            });
        }

        // Format dates for input fields
        $startDateFormatted = $startDate->format('Y-m-d');
        $endDateFormatted = $endDate->format('Y-m-d');

        return view('reports.therapy', compact('invoices', 'startDateFormatted', 'endDateFormatted', 'type'));
    }

    public function sales(Request $request)
    {
        // Get dates from request or use defaults
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        // Convert to Carbon instances
        if ($startDateInput) {
            $startDate = Carbon::parse($startDateInput)->startOfDay();
        } else {
            $startDate = Carbon::today()->startOfMonth();
        }

        if ($endDateInput) {
            $endDate = Carbon::parse($endDateInput)->endOfDay();
        } else {
            $endDate = Carbon::today()->endOfDay();
        }

        $therapyInvoices = TherapyInvoice::with('customer')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        $medicineInvoices = MedicineInvoice::with('customer')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $therapyTotal = $therapyInvoices->sum('total_amount');
        $medicineTotal = $medicineInvoices->sum('total_amount');
        $grandTotal = $therapyTotal + $medicineTotal;

        // Format dates for input fields
        $startDateFormatted = $startDate->format('Y-m-d');
        $endDateFormatted = $endDate->format('Y-m-d');

        return view('reports.sales', compact('therapyInvoices', 'medicineInvoices', 'therapyTotal', 'medicineTotal', 'grandTotal', 'startDateFormatted', 'endDateFormatted'));
    }

    public function dues()
    {
        $therapyDues = TherapyInvoice::where('due_amount', '>', 0)
            ->with('customer')
            ->get();
        $medicineDues = MedicineInvoice::where('due_amount', '>', 0)
            ->with('customer')
            ->get();

        $totalDues = $therapyDues->sum('due_amount') + $medicineDues->sum('due_amount');

        return view('reports.dues', compact('therapyDues', 'medicineDues', 'totalDues'));
    }

    public function expiry()
    {
        $today = Carbon::today();
        $expired = Medicine::where('expiry_date', '<', $today)->orderBy('expiry_date')->get();
        $nearExpiry = Medicine::where('expiry_date', '<=', $today->copy()->addDays(30))
            ->where('expiry_date', '>=', $today)
            ->orderBy('expiry_date')
            ->get();

        return view('reports.expiry', compact('expired', 'nearExpiry'));
    }
}

