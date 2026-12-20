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

                @include('categories.partials.form', ['category' => null])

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
