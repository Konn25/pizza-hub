@extends('layouts.app')

@section('title', 'Categories | PizzaHub')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Categories Total: {{ $totalCategories }}</h1>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Add Category
        </a>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created at</th>
                            <th>Last modified</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>

                                <td>{{ $category->name }}</td>

                                <td>
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $category->created_at?->format('Y-m-d H:i') }}
                                </td>
                                <td>{{ $category->updated_at?->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-info">
                                        View
                                    </a>

                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    @foreach ($categories as $category)
        @include('categories.partials.delete-modal', [
            'category' => $category,
        ])
    @endforeach

@endsection
