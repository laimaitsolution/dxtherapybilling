@extends('layouts.app')

@section('title', 'Create Medicine Invoice')
@section('page-title', 'Create Medicine Invoice')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('medicine-invoices.store') }}" method="POST" id="invoiceForm">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <input type="text" class="form-control mb-2" id="customerSearch" placeholder="Search customer by name or mobile">
                    <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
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
                    <input type="text" class="form-control mb-2" id="doctorSearch" placeholder="Search doctor">
                    <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id">
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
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
                <label class="form-label">Medicines <span class="text-danger">*</span></label>
                <div id="medicineItems">
                    <div class="medicine-item mb-3 border p-3 rounded">
                        <div class="row">
                            <div class="col-md-5">
                                <input type="text" class="form-control mb-2 medicine-search" placeholder="Search medicine">
                                <select class="form-select medicine-select" name="items[0][medicine_id]" required>
                                    <option value="">Select Medicine</option>
                                    @foreach($medicines as $medicine)
                                        <option value="{{ $medicine->id }}" data-price="{{ $medicine->price }}" data-stock="{{ $medicine->stock_quantity }}">
                                            {{ $medicine->name }} - Tk. {{ number_format($medicine->price, 2) }} (Stock: {{ $medicine->stock_quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control quantity-input" name="items[0][quantity]" value="1" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="items[0][dosage_instructions]" placeholder="Dosage instructions">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm remove-item" style="display:none;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-secondary" id="addMedicine">
                    <i class="bi bi-plus"></i> Add Medicine
                </button>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="discount" class="form-label">Discount (Tk.)</label>
                    <input type="number" step="0.01" class="form-control" id="discount" name="discount" value="{{ old('discount', 0) }}" min="0">
                </div>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Create Invoice
                </button>
                <a href="{{ route('medicine-invoices.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let itemIndex = 1;
    const medicineItemsContainer = document.getElementById('medicineItems');

    function setupSelectSearch(searchInput, selectElement) {
        if (!searchInput || !selectElement) {
            return;
        }

        const filterOptions = () => {
            const filter = searchInput.value.toLowerCase();
            let firstVisible = null;
            Array.from(selectElement.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                const match = option.text.toLowerCase().includes(filter);
                option.hidden = !match;
                if (match && !firstVisible) {
                    firstVisible = option;
                }
            });

            const selectedOption = selectElement.options[selectElement.selectedIndex];
            if (!selectedOption || selectedOption.hidden) {
                selectElement.value = firstVisible ? firstVisible.value : '';
            }
        };

        searchInput.addEventListener('input', filterOptions);
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
        filterOptions();
    }

    setupSelectSearch(document.getElementById('customerSearch'), document.getElementById('customer_id'));
    setupSelectSearch(document.getElementById('doctorSearch'), document.getElementById('doctor_id'));

    const initialMedicineItem = medicineItemsContainer.querySelector('.medicine-item');
    setupSelectSearch(initialMedicineItem.querySelector('.medicine-search'), initialMedicineItem.querySelector('.medicine-select'));

    document.getElementById('addMedicine').addEventListener('click', function () {
        const template = document.querySelector('.medicine-item').cloneNode(true);
        template.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace('[0]', '[' + itemIndex + ']');
            if (el.classList.contains('medicine-select')) {
                el.value = '';
            } else if (el.classList.contains('quantity-input')) {
                el.value = 1;
            } else {
                el.value = '';
            }
        });
        const searchInput = template.querySelector('.medicine-search');
        if (searchInput) {
            searchInput.value = '';
        }

        template.querySelector('.remove-item').style.display = 'block';
        template.querySelector('.remove-item').addEventListener('click', function () {
            this.closest('.medicine-item').remove();
        });

        medicineItemsContainer.appendChild(template);
        setupSelectSearch(searchInput, template.querySelector('.medicine-select'));
        itemIndex++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.medicine-item').remove();
        }
    });
});
</script>
@endpush
@endsection

