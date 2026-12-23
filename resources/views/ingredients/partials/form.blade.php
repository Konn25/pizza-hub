<div class="mb-3">
    <label for="category_id" class="form-label">
        Category
    </label>

    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">Select category</option>

        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $ingredient->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Name</label>

    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $ingredient->name ?? '') }}" minlength="3" maxlength="150" required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">
        Description
    </label>

    <textarea name="description" id="description" rows="4" maxlength="500"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $ingredient->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="quantity" class="form-label">
            Quantity
        </label>

        @if ($ingredient)
            <div class="mb-3">
                <label class="form-label">
                    Current stock
                </label>

                <input type="text" class="form-control"
                    value="{{ $ingredient->quantity }} {{ $ingredient->unit->value }}" readonly>

                <div class="form-text">
                    Stock can only be modified through
                    inventory movements.
                </div>
            </div>
        @else
            <div class="alert alert-info">
                New ingredients start with zero stock.
                Use Stock IN to add inventory.
            </div>
        @endif

        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="min_quantity" class="form-label">
            Minimum quantity
        </label>

        <input type="number" name="min_quantity" id="min_quantity" min="0" step="0.001" max="999999999.999"
            value="{{ old('min_quantity', $ingredient->min_quantity ?? 0) }}"
            class="form-control @error('min_quantity') is-invalid @enderror" required>

        @error('min_quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="unit" class="form-label">Unit</label>

    <select name="unit" id="unit" class="form-select @error('unit') is-invalid @enderror" required>
        <option value="">Select unit</option>

        @foreach ($units as $unit)
            <option value="{{ $unit->value }}" @selected(old('unit', $ingredient?->unit?->value ?? '') === $unit->value)>
                {{ $unit->label() }}
            </option>
        @endforeach
    </select>

    @error('unit')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="purchase_price" class="form-label">
        Purchase price (HUF / unit)
    </label>

    <input type="number" name="purchase_price" id="purchase_price" min="0" step="0.01" max="9999999999.99"
        value="{{ old('purchase_price', $ingredient->purchase_price ?? 0) }}"
        class="form-control @error('purchase_price') is-invalid @enderror" required>

    @error('purchase_price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
