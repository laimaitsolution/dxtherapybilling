<?php

namespace App\Http\Controllers;

use App\Models\MedicineInvoice;
use App\Models\MedicineInvoiceItem;
use App\Models\Medicine;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Payment;
use Illuminate\Http\Request;

class MedicineInvoiceController extends Controller
{
    public function index()
    {
        $invoices = MedicineInvoice::with(['customer', 'doctor'])
            ->latest()
            ->paginate(15);
        return view('medicine-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        return view('medicine-invoices.create', compact('customers', 'medicines', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.dosage_instructions' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check stock availability
        foreach ($validated['items'] as $item) {
            $medicine = Medicine::find($item['medicine_id']);
            if ($medicine->stock_quantity < $item['quantity']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Insufficient stock for {$medicine->name}. Available: {$medicine->stock_quantity}");
            }
        }

        $invoice = MedicineInvoice::create([
            'customer_id' => $validated['customer_id'],
            'doctor_id' => $validated['doctor_id'] ?? null,
            'discount' => $validated['discount'] ?? 0,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $medicine = Medicine::find($item['medicine_id']);
            $unitPrice = $medicine->price;
            $totalPrice = $unitPrice * $item['quantity'];
            $subtotal += $totalPrice;

            MedicineInvoiceItem::create([
                'medicine_invoice_id' => $invoice->id,
                'medicine_id' => $item['medicine_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'dosage_instructions' => $item['dosage_instructions'] ?? null,
            ]);

            // Deduct stock
            $medicine->decrement('stock_quantity', $item['quantity']);
        }

        $invoice->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal - ($validated['discount'] ?? 0),
            'due_amount' => $subtotal - ($validated['discount'] ?? 0),
        ]);

        return redirect()->route('medicine-invoices.show', $invoice)
            ->with('success', 'Medicine invoice created successfully.');
    }

    public function show(MedicineInvoice $medicineInvoice)
    {
        $medicineInvoice->load(['customer', 'doctor', 'items.medicine', 'creator', 'payments.creator']);
        return view('medicine-invoices.show', compact('medicineInvoice'));
    }

    public function addPayment(Request $request, MedicineInvoice $medicineInvoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $paymentAmount = $validated['amount'];
        $currentDue = $medicineInvoice->due_amount;

        if ($paymentAmount > $currentDue) {
            return redirect()->back()->with('error', 'Payment amount cannot exceed due amount (Tk. ' . number_format($currentDue, 2) . ').');
        }

        // Create payment record
        $payment = Payment::create([
            'paymentable_type' => MedicineInvoice::class,
            'paymentable_id' => $medicineInvoice->id,
            'amount' => $paymentAmount,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Update invoice totals
        $newPaidAmount = $medicineInvoice->paid_amount + $paymentAmount;
        $newDueAmount = $medicineInvoice->total_amount - $newPaidAmount;

        $medicineInvoice->update([
            'paid_amount' => $newPaidAmount,
            'due_amount' => $newDueAmount,
        ]);

        // Refresh the model
        $medicineInvoice->refresh();

        return redirect()->route('medicine-invoices.show', $medicineInvoice)
            ->with('success', 'Payment of Tk. ' . number_format($paymentAmount, 2) . ' recorded successfully.');
    }
}

