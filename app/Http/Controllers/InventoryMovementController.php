<?php

namespace App\Http\Controllers;

use App\Enums\MovementType;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StoreInventoryMovementRequest;
use App\Models\Ingredient;
use App\Models\InventoryMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class InventoryMovementController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'ingredient_id' => [
                'bail',
                'nullable',
                'integer',
                'exists:ingredients,id',
            ],

            'type' => [
                'nullable',
                Rule::enum(MovementType::class),
            ],

            'date_from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'date_to' => [
                'nullable',
                'date_format:Y-m-d',

                Rule::when($request->filled('date_from'), ['after_or_equal:date_from']),
            ],

            'per_page' => [
                'nullable',
                'integer',
                'in:10,25,50,100',
            ],
        ]);

        $search = $validated['search'] ?? '';
        $ingredientId = $validated['ingredient_id'] ?? null;
        $type = $validated['type'] ?? null;
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 25);

        $movements = InventoryMovement::query()
            ->with('ingredient.category')

            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas(
                        'ingredient',
                        function ($query) use ($search) {
                            $query->where(
                                'name',
                                'ilike',
                                "%{$search}%"
                            );
                        }
                    )->orWhere(
                        'note',
                        'ilike',
                        "%{$search}%"
                    );
                });
            })

            ->when($ingredientId !== null, function ($query) use ($ingredientId) {
                $query->where('ingredient_id', $ingredientId);
            })

            ->when($type !== null, function ($query) use ($type) {
                $query->where('type', $type);
            })

            ->when($dateFrom !== null, function ($query) use ($dateFrom) {
                $query->where(
                    'created_at',
                    '>=',
                    $dateFrom . ' 00:00:00'
                );
            })

            ->when($dateTo !== null, function ($query) use ($dateTo) {
                $query->where(
                    'created_at',
                    '<',
                    \Carbon\Carbon::parse($dateTo)
                        ->addDay()
                        ->startOfDay()
                );
            })

            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $ingredients = Ingredient::query()
            ->orderBy('name')
            ->get();

        $movementTypes = MovementType::cases();

        $statistics = InventoryMovement::query()
            ->selectRaw("COUNT(*) AS total, COUNT(*) FILTER (WHERE type = 'IN') AS stock_in, COUNT(*) FILTER ( WHERE type = 'OUT') AS stock_out")
            ->toBase()
            ->first();

        return view(
            'inventory_movements.index',
            compact(
                'movements',
                'ingredients',
                'movementTypes',
                'statistics',
                'search',
                'ingredientId',
                'type',
                'dateFrom',
                'dateTo',
                'perPage'
            )
        );
    }

    public function create(Request $request): View
    {
        $validated = $request->validate([
            'ingredient_id' => [
                'bail',
                'nullable',
                'integer',
                'exists:ingredients,id',
            ],
            'type' => [
                'nullable',
                Rule::in(['IN', 'OUT']),
            ],
        ]);

        $ingredients = Ingredient::query()
            ->with('category')
            ->orderBy('name')
            ->get();

        $selectedIngredientId =
            $validated['ingredient_id'] ?? null;

        $selectedType =
            $validated['type'] ?? MovementType::IN->value;

        $movementTypes = [
            MovementType::IN,
            MovementType::OUT,
        ];

        return view(
            'inventory_movements.create',
            compact(
                'ingredients',
                'selectedIngredientId',
                'selectedType',
                'movementTypes'
            )
        );
    }

    public function store(StoreInventoryMovementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $ingredientId = (int) $validated['ingredient_id'];
        $quantity = (string) $validated['quantity'];
        $note = $validated['note'] ?? null;

        $type = MovementType::from($validated['type']);

        try {
            $movement = match ($type) {
                MovementType::IN =>
                $this->inventoryService->stockIn(
                    $ingredientId,
                    $quantity,
                    $note
                ),

                MovementType::OUT =>
                $this->inventoryService->stockOut(
                    $ingredientId,
                    $quantity,
                    $note
                ),

                default => throw new InvalidArgumentException(
                    'Unsupported movement type.'
                ),
            };
        } catch (InsufficientStockException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => $exception->getMessage(),
                ]);
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => $exception->getMessage(),
                ]);
        }

        return redirect()
            ->route('inventory-movements.show', $movement)
            ->with(
                'success',
                'Inventory movement created successfully!'
            );
    }

    public function show(InventoryMovement $inventoryMovement): View
    {
        $inventoryMovement->load('ingredient.category');

        return view('inventory_movements.show', compact('inventoryMovement'));
    }
}
