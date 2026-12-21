@extends('layouts.app')

@section('title', 'Ingredients | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ingredients</h1>

        <a href="{{ route('ingredients.create') }}" class="btn btn-primary">
            + Add Ingredient
        </a>
    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-2">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total ingredients</div>
                    <h2>{{ $totalIngredients }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-2">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Low stock</div>
                    <h2 class="text-warning">{{ $lowStockCount }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-2">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Out of stock</div>
                    <h2 class="text-danger">{{ $outOfStockCount }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('ingredients.index') }}" class="row g-2">

                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search ingredients..."
                        maxlength="150" value="{{ $search }}">
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">All categories</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($categoryId == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="stock_status" class="form-select">
                        <option value="">All statuses</option>

                        @foreach ($stockStatuses as $status)
                            <option value="{{ $status->value }}" @selected($stockStatus === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <select name="per_page" class="form-select">
                        @foreach ([10, 25, 50, 100] as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Minimum</th>
                            <th>Purchase price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ingredients as $ingredient)
                            <tr>
                                <td>{{ $ingredient->id }}</td>

                                <td>{{ $ingredient->name }}</td>

                                <td>
                                    {{ $ingredient->category->name }}
                                </td>

                                <td>
                                    {{ $ingredient->quantity }}
                                    {{ $ingredient->unit->value }}
                                </td>

                                <td>
                                    {{ $ingredient->min_quantity }}
                                    {{ $ingredient->unit->value }}
                                </td>

                                <td>
                                    {{ $ingredient->purchase_price }} Ft
                                </td>

                                <td>
                                    <span class="badge {{ $ingredient->stock_status->badgeClass() }}">
                                        {{ $ingredient->stock_status->label() }}
                                    </span>
                                </td>

                                <td class="text-nowrap">

                                    <a href="{{ route('ingredients.show', $ingredient) }}" class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteIngredientModal{{ $ingredient->id }}">
                                        Delete
                                    </button>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No ingredients found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <p class="text-muted">
                Showing {{ $ingredients->firstItem() ?? 0 }}
                to {{ $ingredients->lastItem() ?? 0 }}
                of {{ $ingredients->total() }} results
            </p>

            {{ $ingredients->links() }}

        </div>
    </div>

    @foreach ($ingredients as $ingredient)
        @include('ingredients.partials.delete-modal', [
            'ingredient' => $ingredient,
        ])
    @endforeach

@endsection
