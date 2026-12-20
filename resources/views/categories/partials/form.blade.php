<div class="mb-3">

    <label for="name" class="form-label">
        Category name *
    </label>

    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $category->name ?? '') }}" minlength="3" maxlength="100" required>

    @error('name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="description" class="form-label">
        Description
    </label>

    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
        rows="4" maxlength="500">{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
