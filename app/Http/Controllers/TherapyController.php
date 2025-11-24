<?php

namespace App\Http\Controllers;

use App\Models\Therapy;
use Illuminate\Http\Request;

class TherapyController extends Controller
{
    public function index()
    {
        $therapies = Therapy::latest()->paginate(15);
        return view('therapies.index', compact('therapies'));
    }

    public function create()
    {
        return view('therapies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        Therapy::create($validated);

        return redirect()->route('therapies.index')
            ->with('success', 'Therapy created successfully.');
    }

    public function edit(Therapy $therapy)
    {
        return view('therapies.edit', compact('therapy'));
    }

    public function update(Request $request, Therapy $therapy)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $therapy->update($validated);

        return redirect()->route('therapies.index')
            ->with('success', 'Therapy updated successfully.');
    }

    public function destroy(Therapy $therapy)
    {
        $therapy->delete();

        return redirect()->route('therapies.index')
            ->with('success', 'Therapy deleted successfully.');
    }
}

