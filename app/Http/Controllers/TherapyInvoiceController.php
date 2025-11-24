<?php

namespace App\Http\Controllers;

use App\Models\TherapyInvoice;
use App\Models\TherapyInvoiceItem;
use App\Models\Customer;
use App\Models\Therapy;
use App\Models\Doctor;
use App\Models\Payment;
use Illuminate\Http\Request;

class TherapyInvoiceController extends Controller
{
    public function index()
    {
        $invoices = TherapyInvoice::with(['customer', 'doctor'])
            ->latest()
            ->paginate(15);
        return view('therapy-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $therapies = Therapy::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        return view('therapy-invoices.create', compact('customers', 'therapies', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'items' => 'required|array|min:1',
            'items.*.therapy_id' => 'required|exists:therapies,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $invoice = TherapyInvoice::create([
            'customer_id' => $validated['customer_id'],
            'doctor_id' => $validated['doctor_id'] ?? null,
            'status' => 'draft',
            'discount' => $validated['discount'] ?? 0,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $therapy = Therapy::find($item['therapy_id']);
            $unitPrice = $therapy->price;
            $totalPrice = $unitPrice * $item['quantity'];
            $subtotal += $totalPrice;

            TherapyInvoiceItem::create([
                'therapy_invoice_id' => $invoice->id,
                'therapy_id' => $item['therapy_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        $invoice->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal - ($validated['discount'] ?? 0),
            'due_amount' => $subtotal - ($validated['discount'] ?? 0),
        ]);

        return redirect()->route('therapy-invoices.show', $invoice)
            ->with('success', 'Therapy invoice created successfully.');
    }

    public function show(TherapyInvoice $therapyInvoice)
    {
        $therapyInvoice->load(['customer', 'doctor', 'items.therapy', 'creator', 'payments.creator']);
        return view('therapy-invoices.show', compact('therapyInvoice'));
    }

    public function edit(TherapyInvoice $therapyInvoice)
    {
        if ($therapyInvoice->status !== 'draft') {
            return redirect()->route('therapy-invoices.show', $therapyInvoice)
                ->with('error', 'Cannot edit completed invoice.');
        }

        $customers = Customer::orderBy('name')->get();
        $therapies = Therapy::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $therapyInvoice->load('items');
        return view('therapy-invoices.edit', compact('therapyInvoice', 'customers', 'therapies', 'doctors'));
    }

    public function update(Request $request, TherapyInvoice $therapyInvoice)
    {
        if ($therapyInvoice->status !== 'draft') {
            return redirect()->route('therapy-invoices.show', $therapyInvoice)
                ->with('error', 'Cannot edit completed invoice.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'items' => 'required|array|min:1',
            'items.*.therapy_id' => 'required|exists:therapies,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $therapyInvoice->update([
            'customer_id' => $validated['customer_id'],
            'doctor_id' => $validated['doctor_id'] ?? null,
            'discount' => $validated['discount'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        $therapyInvoice->items()->delete();

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $therapy = Therapy::find($item['therapy_id']);
            $unitPrice = $therapy->price;
            $totalPrice = $unitPrice * $item['quantity'];
            $subtotal += $totalPrice;

            TherapyInvoiceItem::create([
                'therapy_invoice_id' => $therapyInvoice->id,
                'therapy_id' => $item['therapy_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        $therapyInvoice->update([
            'subtotal' => $subtotal,
            'total_amount' => $subtotal - ($validated['discount'] ?? 0),
            'due_amount' => ($subtotal - ($validated['discount'] ?? 0)) - $therapyInvoice->paid_amount,
        ]);

        return redirect()->route('therapy-invoices.show', $therapyInvoice)
            ->with('success', 'Therapy invoice updated successfully.');
    }

    public function complete(TherapyInvoice $therapyInvoice)
    {
        if ($therapyInvoice->status === 'completed') {
            return redirect()->back()->with('error', 'Invoice already completed.');
        }

        $therapyInvoice->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Invoice marked as completed.');
    }

    public function addPayment(Request $request, TherapyInvoice $therapyInvoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $paymentAmount = $validated['amount'];
        $currentDue = $therapyInvoice->due_amount;

        if ($paymentAmount > $currentDue) {
            return redirect()->back()->with('error', 'Payment amount cannot exceed due amount (Tk. ' . number_format($currentDue, 2) . ').');
        }

        // Create payment record
        $payment = Payment::create([
            'paymentable_type' => TherapyInvoice::class,
            'paymentable_id' => $therapyInvoice->id,
            'amount' => $paymentAmount,
            'payment_date' => $validated['payment_date'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Update invoice totals
        $newPaidAmount = $therapyInvoice->paid_amount + $paymentAmount;
        $newDueAmount = $therapyInvoice->total_amount - $newPaidAmount;

        $therapyInvoice->update([
            'paid_amount' => $newPaidAmount,
            'due_amount' => $newDueAmount,
        ]);

        // Refresh the model
        $therapyInvoice->refresh();

        return redirect()->route('therapy-invoices.show', $therapyInvoice)
            ->with('success', 'Payment of Tk. ' . number_format($paymentAmount, 2) . ' recorded successfully.');
    }
}

