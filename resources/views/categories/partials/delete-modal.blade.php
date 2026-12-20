<div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1"
    aria-labelledby="deleteCategoryLabel{{ $category->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deleteCategoryLabel{{ $category->id }}">
                    Delete Category
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <p>
                    Are you sure you want to delete
                    <strong>{{ $category->name }}</strong>?
                </p>

                <p class="text-danger mb-0">
                    This action cannot be undone.
                </p>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <form action="{{ route('categories.destroy', $category) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete Category
                    </button>
                </form>

            </div>

        </div>

    </div>
</div>
