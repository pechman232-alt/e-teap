<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceCategory;
use App\Services\Finance\SharedFinanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display shared and default categories.
     */
    public function index(SharedFinanceService $shared)
    {
        $shared->authorize();

        $categories = FinanceCategory::query()
            ->where(function ($query) use ($shared) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $shared->ownerId());
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('finance.categories.index', compact('categories'));
    }

    /**
     * Store a shared category.
     */
    public function store(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $data = $this->validated($request);

        $data['user_id'] = $shared->ownerId();
        $data['is_default'] = false;
        $data['is_active'] = true;

        FinanceCategory::create($data);

        return back()->with(
            'success',
            'Category created successfully.'
        );
    }

    /**
     * Update a shared category.
     */
    public function update(
        Request $request,
        FinanceCategory $category,
        SharedFinanceService $shared
    ) {
        $shared->authorize();
        $this->authorizeCategory($category, $shared);

        abort_if(
            $category->is_default,
            403,
            'Default categories cannot be edited.'
        );

        $data = $this->validated($request);

        $category->update($data);

        return back()->with(
            'success',
            'Category updated successfully.'
        );
    }

    /**
     * Delete a shared category.
     */
    public function destroy(
        FinanceCategory $category,
        SharedFinanceService $shared
    ) {
        $shared->authorize();
        $this->authorizeCategory($category, $shared);

        abort_if(
            $category->is_default,
            403,
            'Default categories cannot be deleted.'
        );

        // Check transactions created by BOTH admins.
        $hasTransactions = $shared->transactions()
            ->where('category_id', $category->id)
            ->exists();

        if ($hasTransactions) {
            return back()->with(
                'error',
                'This category is used by transactions. Deactivate it instead.'
            );
        }

        $category->delete();

        return back()->with(
            'success',
            'Category deleted successfully.'
        );
    }

    /**
     * Activate or deactivate a shared category.
     */
    public function toggle(
        FinanceCategory $category,
        SharedFinanceService $shared
    ) {
        $shared->authorize();
        $this->authorizeCategory($category, $shared);

        abort_if(
            $category->is_default,
            403,
            'Default categories cannot be changed.'
        );

        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        return back()->with(
            'success',
            'Category status updated successfully.'
        );
    }

    /**
     * Validate and prepare category data.
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'type' => [
                'required',
                Rule::in(['income', 'expense']),
            ],

            'icon' => [
                'nullable',
                'string',
                'max:60',
            ],

            'color' => [
                'nullable',
                'string',
                'max:30',
            ],
        ]);

        $data['icon'] = filled($data['icon'] ?? null)
            ? $data['icon']
            : 'wallet';

        $data['color'] = filled($data['color'] ?? null)
            ? $data['color']
            : '#16A34A';

        return $data;
    }

    /**
     * Only shared-owner categories can be managed.
     * Global default categories remain visible but protected.
     */
    private function authorizeCategory(
        FinanceCategory $category,
        SharedFinanceService $shared
    ): void {
        abort_unless(
            (int) $category->user_id === $shared->ownerId(),
            403,
            'You are not authorized to manage this category.'
        );
    }
}
