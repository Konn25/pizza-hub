@extends('layouts.app')

@section('title', 'Category Details | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Category Details</h1>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <dl class="row">

                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">
                    {{ $category->id }}
                </dd>

                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">
                    {{ $category->name }}
                </dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">
                    {{ $category->description ?? '-' }}
                </dd>

                <dt class="col-sm-3">Created at</dt>
                <dd class="col-sm-9">
                    {{ $category->created_at?->format('Y-m-d H:i:s') }}
                </dd>

                <dt class="col-sm-3">Updated at</dt>
                <dd class="col-sm-9">
                    {{ $category->updated_at?->format('Y-m-d H:i:s') }}
                </dd>

            </dl>

            <hr>

            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                Edit Category
            </a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                data-bs-target="#deleteCategoryModal{{ $category->id }}">
                Delete Category
            </button>

            @include('categories.partials.delete-modal', [
                'category' => $category,
            ])

        </div>
    </div>

@endsection
