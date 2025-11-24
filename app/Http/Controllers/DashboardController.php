<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\TherapyInvoice;
use App\Models\MedicineInvoice;
use App\Models\Medicine;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $stats = [
            'total_customers' => Customer::count(),
            'therapies_today' => TherapyInvoice::whereDate('created_at', $today)->count(),
            'medicines_sold_today' => MedicineInvoice::whereDate('created_at', $today)
                ->with('items')
                ->get()
                ->sum(function ($invoice) {
                    return $invoice->items->sum('quantity');
                }),
            'pending_dues' => TherapyInvoice::where('due_amount', '>', 0)
                ->sum('due_amount') + MedicineInvoice::where('due_amount', '>', 0)
                ->sum('due_amount'),
            'low_stock_medicines' => Medicine::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
            'expired_medicines' => Medicine::where('expiry_date', '<', $today)->count(),
            'near_expiry_medicines' => Medicine::where('expiry_date', '<=', $today->copy()->addDays(30))
                ->where('expiry_date', '>=', $today)
                ->count(),
        ];

        $lowStockMedicines = Medicine::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity', 'asc')
            ->limit(10)
            ->get();

        $expiredMedicines = Medicine::where('expiry_date', '<', $today)
            ->orderBy('expiry_date', 'asc')
            ->limit(10)
            ->get();

        $nearExpiryMedicines = Medicine::where('expiry_date', '<=', $today->copy()->addDays(30))
            ->where('expiry_date', '>=', $today)
            ->orderBy('expiry_date', 'asc')
            ->limit(10)
            ->get();

        $pendingDues = TherapyInvoice::where('due_amount', '>', 0)
            ->with('customer')
            ->orderBy('due_amount', 'desc')
            ->limit(10)
            ->get()
            ->merge(
                MedicineInvoice::where('due_amount', '>', 0)
                    ->with('customer')
                    ->orderBy('due_amount', 'desc')
                    ->limit(10)
                    ->get()
            );

        return view('dashboard', compact('stats', 'lowStockMedicines', 'expiredMedicines', 'nearExpiryMedicines', 'pendingDues'));
    }
}

