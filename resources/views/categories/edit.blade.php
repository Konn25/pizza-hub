@extends('layouts.app')

@section('title', 'Edit Category | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Category</h1>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('categories.update', $category) }}" method="POST">

                @csrf
                @method('PUT')

                @include('categories.partials.form', ['category' => $category])

                <button type="submit" class="btn btn-success">
                    Update Category
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

@endsection
