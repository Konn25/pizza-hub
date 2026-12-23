@extends('layouts.app')

@section('title', 'Inventory Movements | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Inventory Movements</h1>

        <a href="{{ route('inventory-movements.create') }}" class="btn btn-primary">
            + New Movement
        </a>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Total movements
                    </small>

                    <h2>{{ $statistics->total }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Stock IN
                    </small>

                    <h2 class="text-success">
                        {{ $statistics->stock_in }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Stock OUT
                    </small>

                    <h2 class="text-danger">
                        {{ $statistics->stock_out }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('inventory-movements.index') }}" method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">
                        Search
                    </label>

                    <input type="text" name="search" class="form-control" value="{{ $search }}"
                        placeholder="Ingredient or note" maxlength="150">
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Ingredient
                    </label>

                    <select name="ingredient_id" class="form-select">
                        <option value="">
                            All ingredients
                        </option>

                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" @selected($ingredientId == $ingredient->id)>
                                {{ $ingredient->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Movement type
                    </label>

                    <select name="type" class="form-select">
                        <option value="">
                            All types
                        </option>

                        @foreach ($movementTypes as $movementType)
                            <option value="{{ $movementType->value }}" @selected($type === $movementType->value)>
                                {{ $movementType->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">
                        Date from
                    </label>

                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">
                        Date to
                    </label>

                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        Per page
                    </label>

                    <select name="per_page" class="form-select">
                        @foreach ([10, 25, 50, 100] as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('inventory-movements.index') }}" class="btn btn-outline-secondary">
                        Clear
                    </a>
                </div>

                @if ($errors->any())
                    <div class="col-12">
                        <div class="alert alert-danger mb-0">
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ingredient</th>
                        <th>Type</th>
                        <th>Before</th>
                        <th>Quantity</th>
                        <th>After</th>
                        <th>Note</th>
                        <th>Created at</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->id }}</td>

                            <td>
                                <a
                                    href="{{ route('ingredients.show', $movement->ingredient) }}">
                                    {{ $movement->ingredient->name }}
                                </a>
                            </td>

                            <td>
                                <span class="badge {{ $movement->type->badgeClass() }}">
                                    {{ $movement->type->label() }}
                                </span>
                            </td>

                            <td>
                                {{ $movement->quantity_before }}
                                {{ $movement->unit->value }}
                            </td>

                            <td
                                class="{{ $movement->type->value === 'OUT' ? 'text-danger' : 'text-success' }}">

                                {{ $movement->type->value === 'OUT' ? '-' : '+' }}

                                {{ $movement->quantity }}
                                {{ $movement->unit->value }}
                            </td>

                            <td>
                                {{ $movement->quantity_after }}
                                {{ $movement->unit->value }}
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($movement->note ?? '-', 40) }}
                            </td>

                            <td>
                                {{ $movement->created_at?->format('Y-m-d H:i:s') }}
                            </td>

                            <td>
                                <a href="{{ route('inventory-movements.show', $movement) }}"
                                    class="btn btn-sm btn-info">
                                    View
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No inventory movements found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer">

            <div class="text-muted mb-2">
                Showing {{ $movements->firstItem() ?? 0 }}
                to {{ $movements->lastItem() ?? 0 }}
                of {{ $movements->total() }} results
            </div>

            {{ $movements->links() }}

        </div>
    </div>

@endsection
