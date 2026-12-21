@extends('layouts.app')

@section('title', 'Categories | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Categories Total: {{ $totalCategories }}</h1>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Add Category
        </a>
    </div>

    <form action="{{ route('categories.index') }}" method="GET" class="mb-4">

        <div class="row g-2">

            <div class="col-md-6">

                <input type="search" name="search" class="form-control @error('search') is-invalid @enderror"
                    placeholder="Search categories..." value="{{ $search }}" maxlength="100">

                @error('search')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Clear
                </a>

            </div>

        </div>

    </form>
    <select name="per_page" class="form-select" onchange="this.form.submit()">

        @foreach ([10, 25, 50, 100] as $size)
            <option value="{{ $size }}" @selected($perPage === $size)>
                {{ $size }} records
            </option>
        @endforeach

    </select>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Ingredients</th>
                            <th>Description</th>
                            <th>Created at</th>
                            <th>Last modified</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>

                                <td>{{ $category->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $category->ingredients_count }}
                                    </span>
                                </td>
                                <td>
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $category->created_at?->format('Y-m-d H:i') }}
                                </td>
                                <td>{{ $category->updated_at?->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
    <div class="d-flex justify-content-between
            align-items-center flex-wrap mt-3">

        <div class="text-muted">
            Showing {{ $categories->firstItem() ?? 0 }}
            to {{ $categories->lastItem() ?? 0 }}
            of {{ $categories->total() }} results
        </div>

        <div>
            {{ $categories->links() }}
        </div>

    </div>

    @foreach ($categories as $category)
        @include('categories.partials.delete-modal', [
            'category' => $category,
        ])
    @endforeach

@endsection
