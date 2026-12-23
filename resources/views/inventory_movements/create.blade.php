@extends('layouts.app')

@section('title', 'New Inventory Movement | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>New Inventory Movement</h1>

        <a href="{{ route('inventory-movements.index') }}" class="btn btn-outline-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('inventory-movements.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="ingredient_id" class="form-label">
                        Ingredient
                    </label>

                    <select name="ingredient_id" id="ingredient_id"
                        class="form-select @error('ingredient_id') is-invalid @enderror" required>
                        <option value="">
                            Select ingredient
                        </option>

                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" data-stock="{{ $ingredient->quantity }}"
                                data-unit="{{ $ingredient->unit->value }}" data-min-stock="{{ $ingredient->min_quantity }}"
                                @selected(old('ingredient_id', $selectedIngredientId) == $ingredient->id)>
                                {{ $ingredient->name }}
                                ({{ $ingredient->category->name }})
                            </option>
                        @endforeach
                    </select>

                    @error('ingredient_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">
                                Current stock
                            </small>

                            <h4 id="current-stock">
                                -
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">
                                Minimum stock
                            </small>

                            <h4 id="minimum-stock">
                                -
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Movement type
                    </label>

                    @foreach ($movementTypes as $movementType)
                        <div class="form-check">
                            <input type="radio" name="type" id="type_{{ $movementType->value }}"
                                value="{{ $movementType->value }}"
                                class="form-check-input @error('type') is-invalid @enderror" @checked(old('type', $selectedType) === $movementType->value)
                                required>

                            <label class="form-check-label" for="type_{{ $movementType->value }}">
                                {{ $movementType->label() }}
                            </label>
                        </div>
                    @endforeach

                    @error('type')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">
                        Quantity
                    </label>

                    <div class="input-group">
                        <input type="number" name="quantity" id="quantity"
                            class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity') }}"
                            min="0.001" max="999999999.999" step="0.001" required>

                        <span class="input-group-text" id="quantity-unit">
                            -
                        </span>

                        @error('quantity')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="note" class="form-label">
                        Note
                    </label>

                    <textarea name="note" id="note" class="form-control @error('note') is-invalid @enderror" rows="4"
                        maxlength="500">{{ old('note') }}</textarea>

                    @error('note')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="alert alert-secondary" id="stock-preview">
                    Select an ingredient and enter a quantity.
                </div>

                <button type="submit" class="btn btn-success">
                    Save Movement
                </button>

                <a href="{{ route('inventory-movements.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ingredientSelect =
                document.getElementById('ingredient_id');

            const quantityInput =
                document.getElementById('quantity');

            const currentStock =
                document.getElementById('current-stock');

            const minimumStock =
                document.getElementById('minimum-stock');

            const quantityUnit =
                document.getElementById('quantity-unit');

            const preview =
                document.getElementById('stock-preview');

            function updatePreview() {
                const selected =
                    ingredientSelect.selectedOptions[0];

                if (!selected || !selected.value) {
                    currentStock.textContent = '-';
                    minimumStock.textContent = '-';
                    quantityUnit.textContent = '-';

                    preview.className = 'alert alert-secondary';
                    preview.textContent = 'Select an ingredient.';

                    return;
                }

                const stock = Number(selected.dataset.stock);
                const minimum = Number(selected.dataset.minStock);
                const unit = selected.dataset.unit;

                currentStock.textContent =
                    `${stock.toFixed(3)} ${unit}`;

                minimumStock.textContent =
                    `${minimum.toFixed(3)} ${unit}`;

                quantityUnit.textContent = unit;

                const type = document.querySelector(
                    'input[name="type"]:checked'
                )?.value;

                const quantity = Number(quantityInput.value);

                if (!type || !Number.isFinite(quantity) || quantity <= 0) {
                    preview.className = 'alert alert-secondary';
                    preview.textContent = 'Enter a valid quantity.';

                    return;
                }

                const stockMilli = Math.round(stock * 1000);
                const quantityMilli = Math.round(quantity * 1000);

                const expectedMilli = type === 'IN' ?
                    stockMilli + quantityMilli :
                    stockMilli - quantityMilli;

                const expected = expectedMilli / 1000;

                if (expectedMilli < 0) {
                    preview.className = 'alert alert-danger';

                    preview.textContent =
                        'Insufficient stock for this movement.';

                } else if (expectedMilli > 999999999999) {
                    preview.className = 'alert alert-danger';

                    preview.textContent =
                        'Maximum stock quantity exceeded.';

                } else if (expectedMilli === 0) {
                    preview.className = 'alert alert-warning';

                    preview.textContent =
                        `Expected stock: 0.000 ${unit}. Out of stock.`;

                } else if (expectedMilli < Math.round(minimum * 1000)) {
                    preview.className = 'alert alert-warning';

                    preview.textContent =
                        `Expected stock: ${expected.toFixed(3)} ${unit}. Low stock.`;

                } else {
                    preview.className = 'alert alert-success';

                    preview.textContent =
                        `Expected stock: ${expected.toFixed(3)} ${unit}`;
                }
            }

            ingredientSelect.addEventListener(
                'change',
                updatePreview
            );

            quantityInput.addEventListener(
                'input',
                updatePreview
            );

            document.querySelectorAll('input[name="type"]')
                .forEach(input => {
                    input.addEventListener(
                        'change',
                        updatePreview
                    );
                });

            updatePreview();
        });
    </script>
@endpush
