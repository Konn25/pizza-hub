@extends('layouts.app')

@section('title', 'Movement Details | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Movement Details #{{ $inventoryMovement->id }}</h1>

        <a href="{{ route('inventory-movements.index') }}" class="btn btn-outline-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <dl class="row">

                <dt class="col-sm-3">Ingredient</dt>

                <dd class="col-sm-9">
                    <a
                        href="{{ route('ingredients.show', $inventoryMovement->ingredient) }}">
                        {{ $inventoryMovement->ingredient->name }}
                    </a>
                </dd>

                <dt class="col-sm-3">Category</dt>

                <dd class="col-sm-9">
                    {{ $inventoryMovement->ingredient->category->name }}
                </dd>

                <dt class="col-sm-3">Movement type</dt>

                <dd class="col-sm-9">
                    <span class="badge {{ $inventoryMovement->type->badgeClass() }}">
                        {{ $inventoryMovement->type->label() }}
                    </span>
                </dd>

                <dt class="col-sm-3">Quantity before</dt>

                <dd class="col-sm-9">
                    {{ $inventoryMovement->quantity_before }}
                    {{ $inventoryMovement->unit->value }}
                </dd>

                <dt class="col-sm-3">Movement quantity</dt>

                <dd class="col-sm-9">
                    {{ $inventoryMovement->quantity }}
                    {{ $inventoryMovement->unit->value }}
                </dd>

                <dt class="col-sm-3">Quantity after</dt>

                <dd class="col-sm-9 fw-bold">
                    {{ $inventoryMovement->quantity_after }}
                    {{ $inventoryMovement->unit->value }}
                </dd>

                <dt class="col-sm-3">Note</dt>

                <dd class="col-sm-9">
                    {{ $inventoryMovement->note ?? '-' }}
                </dd>

                <dt class="col-sm-3">Created at</dt>

                <dd class="col-sm-9">
                    {{ $inventoryMovement->created_at?->format('Y-m-d H:i:s') }}
                </dd>

            </dl>

            <div class="alert alert-info">
                Inventory movement records cannot be
                edited or deleted through the application.
            </div>

        </div>
    </div>

@endsection
