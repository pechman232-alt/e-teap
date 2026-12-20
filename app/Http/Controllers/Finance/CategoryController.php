<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceCategory;
use App\Models\FinanceTransaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display all default and user's categories.
     */
    public function index(Request $request)
    {
        $categories = FinanceCategory::query()
            ->where(function ($query) use ($request) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $request->user()->id);
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('finance.categories.index', compact('categories'));
    }

    /**
     * Store a new category.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['user_id'] = $request->user()->id;
        $data['is_default'] = false;
        $data['is_active'] = true;

        FinanceCategory::create($data);

        return back()->with(
            'success',
            'Category created successfully.'
        );
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, FinanceCategory $category)
    {
        $this->authorizeCategory($request, $category);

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
     * Delete a category.
     */
    public function destroy(Request $request, FinanceCategory $category)
    {
        $this->authorizeCategory($request, $category);

        abort_if(
            $category->is_default,
            403,
            'Default categories cannot be deleted.'
        );

        $hasTransactions = FinanceTransaction::query()
            ->where('user_id', $request->user()->id)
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
     * Activate or deactivate a category.
     */
    public function toggle(Request $request, FinanceCategory $category)
    {
        $this->authorizeCategory($request, $category);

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

        // Prevent NULL values in database.
        $data['icon'] = filled($data['icon'] ?? null)
            ? $data['icon']
            : 'wallet';

        $data['color'] = filled($data['color'] ?? null)
            ? $data['color']
            : '#16A34A';

        return $data;
    }

    /**
     * Verify category ownership.
     */
    private function authorizeCategory(
        Request $request,
        FinanceCategory $category
    ): void {
        abort_unless(
            (int) $category->user_id === (int) $request->user()->id,
            403,
            'You are not authorized to manage this category.'
        );
    }
}
