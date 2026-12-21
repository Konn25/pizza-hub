<div class="modal fade" id="deleteIngredientModal{{ $ingredient->id }}" tabindex="-1"
    aria-labelledby="deleteIngredientLabel{{ $ingredient->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deleteIngredientLabel{{ $ingredient->id }}">
                    Delete Ingredient
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete
                <strong>{{ $ingredient->name }}</strong>?

                <p class="text-danger mt-2">
                    This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
