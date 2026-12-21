@extends('layouts.app')

@section('title', 'Create Ingredient | PizzaHub')

@section('content')

    <h1 class="mb-4">Create Ingredient</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('ingredients.store') }}" method="POST">
                @csrf

                @include('ingredients.partials.form', [
                    'ingredient' => null,
                ])

                <button type="submit" class="btn btn-success">
                    Save Ingredient
                </button>

                <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </form>

        </div>
    </div>

@endsection
