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

        </div>
    </div>

@endsection
