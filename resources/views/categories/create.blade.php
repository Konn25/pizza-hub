@extends('layouts.app')

@section('title', 'Create Category | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create Category</h1>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('categories.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label for="name" class="form-label">
                        Category name *
                    </label>

                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="100"
                        required>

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
                        rows="4">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-success">
                    Save Category
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection
