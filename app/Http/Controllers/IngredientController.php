<?php

namespace App\Http\Controllers;

use App\Enums\IngredientUnit;
use App\Http\Requests\StoreIngredientRequest;
use App\Http\Requests\UpdateIngredientRequest;
use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Enums\StockStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class IngredientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'stock_status' => ['nullable', Rule::enum(StockStatus::class)],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        ]);

        $search = $validated['search'] ?? '';
        $categoryId = $validated['category_id'] ?? null;
        $stockStatus = $validated['stock_status'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 10);

        $ingredients = Ingredient::query()
            ->with('category')

            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%");
                });
            })

            ->when($categoryId !== null, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })

            ->when($stockStatus !== null, function ($query) use ($stockStatus) {
                match ($stockStatus) {
                    StockStatus::LOW_STOCK->value => $query->lowStock(),
                    StockStatus::OUT_OF_STOCK->value => $query->outOfStock(),
                    StockStatus::IN_STOCK->value => $query->inStock(),
                    default => null,
                };
            })

            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $stockStatuses = StockStatus::cases();

        $totalIngredients = Ingredient::count();
        $lowStockCount = Ingredient::query()->lowStock()->count();
        $outOfStockCount = Ingredient::query()->outOfStock()->count();

        return view('ingredients.index', compact(
            'ingredients',
            'categories',
            'stockStatuses',
            'search',
            'categoryId',
            'stockStatus',
            'perPage',
            'totalIngredients',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $units = IngredientUnit::cases();

        return view('ingredients.create', compact('categories', 'units'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIngredientRequest $request): RedirectResponse
    {
        Ingredient::create($request->validated());

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Ingredient $ingredient): View
    {
        $ingredient->load('category');

        $recentMovements = $ingredient->movements()->latest('id')->limit(5)->get();

        return view('ingredients.show', compact('ingredient', 'recentMovements'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ingredient $ingredient): View
    {
        $categories = Category::orderBy('name')->get();
        $units = IngredientUnit::cases();

        return view('ingredients.edit', compact('ingredient', 'categories', 'units'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIngredientRequest $request, Ingredient $ingredient): RedirectResponse
    {
        DB::transaction(function () use ($request, $ingredient) {
            $lockedIngredient = Ingredient::query()->lockForUpdate()->findOrFail($ingredient->id);

            $validated = $request->validated();

            if ($validated['unit'] !== $lockedIngredient->unit->value && ($lockedIngredient->quantity != 0 || $lockedIngredient->movements()->exists())) {
                throw ValidationException::withMessages(['unit' => 'The unit cannot be changed after stock movements.',]);
            }
            $lockedIngredient->update($validated);
        });

        return redirect()->route('ingredients.index')->with('success', 'Ingredient updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        try {
            $deleted = DB::transaction(function () use ($ingredient) {
                $lockedIngredient = Ingredient::query()->lockForUpdate()->findOrFail($ingredient->id);

                if ($lockedIngredient->quantity != 0 || $lockedIngredient->movements()->exists()) {
                    return false;
                }

                $lockedIngredient->delete();

                return true;
            });
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) !== '23503') {
                throw $exception;
            }

            $deleted = false;
        }

        if (! $deleted) {
            return redirect()->route('ingredients.index')->with('error', 'Cannot delete an ingredient with stock or movement history.');
        }

        return redirect()->route('ingredients.index')->with('success', 'Ingredient deleted successfully!');
    }
}
