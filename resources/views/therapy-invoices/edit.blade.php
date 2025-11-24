@extends('layouts.app')

@section('title', 'Edit Therapy Invoice')
@section('page-title', 'Edit Therapy Invoice')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('therapy-invoices.update', $therapyInvoice) }}" method="POST" id="invoiceForm">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $therapyInvoice->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} - {{ $customer->mobile }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id">
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $therapyInvoice->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Therapies <span class="text-danger">*</span></label>
                <div id="therapyItems">
                    @foreach($therapyInvoice->items as $index => $item)
                        <div class="therapy-item mb-3 border p-3 rounded">
                            <div class="row">
                                <div class="col-md-5">
                                    <select class="form-select therapy-select" name="items[{{ $index }}][therapy_id]" required>
                                        <option value="">Select Therapy</option>
                                        @foreach($therapies as $therapy)
                                            <option value="{{ $therapy->id }}" data-price="{{ $therapy->price }}" {{ $item->therapy_id == $therapy->id ? 'selected' : '' }}>
                                                {{ $therapy->name }} - Tk. {{ number_format($therapy->price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control quantity-input" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="items[{{ $index }}][notes]" value="{{ $item->notes }}" placeholder="Notes (optional)">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-item" {{ $index == 0 ? 'style=display:none;' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-secondary" id="addTherapy">
                    <i class="bi bi-plus"></i> Add Therapy
                </button>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="discount" class="form-label">Discount (Tk.)</label>
                    <input type="number" step="0.01" class="form-control" id="discount" name="discount" value="{{ old('discount', $therapyInvoice->discount) }}" min="0">
                </div>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $therapyInvoice->notes) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update Invoice
                </button>
                <a href="{{ route('therapy-invoices.show', $therapyInvoice) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let itemIndex = {{ $therapyInvoice->items->count() }};
document.getElementById('addTherapy').addEventListener('click', function() {
    const template = document.querySelector('.therapy-item').cloneNode(true);
    template.querySelectorAll('select, input').forEach(el => {
        const oldName = el.name;
        el.name = oldName.replace(/\[(\d+)\]/, '[' + itemIndex + ']');
        if (el.classList.contains('therapy-select')) {
            el.value = '';
        } else if (el.classList.contains('quantity-input')) {
            el.value = 1;
        } else {
            el.value = '';
        }
    });
    template.querySelector('.remove-item').style.display = 'block';
    template.querySelector('.remove-item').addEventListener('click', function() {
        this.closest('.therapy-item').remove();
    });
    document.getElementById('therapyItems').appendChild(template);
    itemIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('.therapy-item').remove();
    }
});
</script>
@endpush
@endsection

