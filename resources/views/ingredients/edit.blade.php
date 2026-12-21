@extends('layouts.app')

@section('title', 'Edit Ingredient | PizzaHub')

@section('content')

    <h1 class="mb-4">Edit Ingredient</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('ingredients.update', $ingredient) }}" method="POST">
                @csrf
                @method('PUT')

                @include('ingredients.partials.form', [
                    'ingredient' => $ingredient,
                ])

                <button type="submit" class="btn btn-success">
                    Update Ingredient
                </button>

                <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </form>

        </div>
    </div>

@endsection
