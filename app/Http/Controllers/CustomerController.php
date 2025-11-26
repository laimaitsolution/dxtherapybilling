<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = Customer::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('mobile', 'like', '%' . $search . '%');
            });
        }
        
        $customers = $query->latest()->paginate(15)->withQueryString();
        
        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|unique:customers,mobile|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'age' => 'nullable|integer|min:0|max:120',
            'gender' => 'nullable|in:male,female,other',
            'date_of_joining' => 'nullable|date',
        ]);

        if (empty($validated['date_of_joining'])) {
            $validated['date_of_joining'] = now()->toDateString();
        }

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['therapyInvoices.items.therapy', 'medicineInvoices.items.medicine']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|unique:customers,mobile,' . $customer->id . '|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'age' => 'nullable|integer|min:0|max:120',
            'gender' => 'nullable|in:male,female,other',
            'date_of_joining' => 'nullable|date',
        ]);

        if (empty($validated['date_of_joining'])) {
            $validated['date_of_joining'] = now()->toDateString();
        }

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}

