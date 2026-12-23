@extends('layouts.app')

@section('title', 'Ingredient Details | PizzaHub')

@section('content')

    <h1 class="mb-4">Ingredient Details</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <dl class="row">

                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $ingredient->id }}</dd>

                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $ingredient->name }}</dd>

                <dt class="col-sm-3">Category</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->category->name }}
                </dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->description ?? '-' }}
                </dd>

                <dt class="col-sm-3">Quantity</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->quantity }}
                    {{ $ingredient->unit->value }}
                </dd>

                <dt class="col-sm-3">Minimum quantity</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->min_quantity }}
                    {{ $ingredient->unit->value }}
                </dd>

                <dt class="col-sm-3">Purchase price</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->purchase_price }} Ft
                </dd>

                <dt class="col-sm-3">Created at</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->created_at?->format('Y-m-d H:i:s') }}
                </dd>

                <dt class="col-sm-3">Updated at</dt>
                <dd class="col-sm-9">
                    {{ $ingredient->updated_at?->format('Y-m-d H:i:s') }}
                </dd>

            </dl>

            <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('ingredients.index') }}" class="btn btn-secondary">
                Back
            </a>
            <div class="d-flex flex-wrap gap-2 mb-4">

                <a href="{{ route('inventory-movements.create', [
                    'ingredient_id' => $ingredient->id,
                    'type' => 'IN',
                ]) }}"
                    class="btn btn-success">
                    + Stock IN
                </a>

                <a href="{{ route('inventory-movements.create', [
                    'ingredient_id' => $ingredient->id,
                    'type' => 'OUT',
                ]) }}"
                    class="btn btn-danger">
                    - Stock OUT
                </a>

                <a href="{{ route('inventory-movements.index', [
                    'ingredient_id' => $ingredient->id,
                ]) }}"
                    class="btn btn-outline-primary">
                    Movement History
                </a>

            </div>

        </div>

        <div class="card shadow-sm mt-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Recent Inventory Movements
                </h5>
            </div>

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Before</th>
                            <th>After</th>
                            <th>Created at</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentMovements as $movement)
                            <tr>
                                <td>
                                    <span class="badge {{ $movement->type->badgeClass() }}">
                                        {{ $movement->type->label() }}
                                    </span>
                                </td>

                                <td>
                                    {{ $movement->quantity }}
                                    {{ $movement->unit->value }}
                                </td>

                                <td>
                                    {{ $movement->quantity_before }}
                                </td>

                                <td>
                                    {{ $movement->quantity_after }}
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
                                <td colspan="6" class="text-center text-muted">
                                    No inventory movements found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="card-footer">
                <a
                    href="{{ route('inventory-movements.index', [
                        'ingredient_id' => $ingredient->id,
                    ]) }}">
                    View all movements
                </a>
            </div>

        </div>
    </div>

@endsection
