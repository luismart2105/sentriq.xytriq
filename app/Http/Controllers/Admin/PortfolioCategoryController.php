<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio-categories.index', [
            'categories' => PortfolioCategory::withCount('works')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->edit(new PortfolioCategory);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->update($request, new PortfolioCategory);
    }

    public function edit(PortfolioCategory $category): View
    {
        return view('admin.portfolio-categories.form', ['category' => $category]);
    }

    public function update(Request $request, PortfolioCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('portfolio_categories')->ignore($category)],
        ], [
            'name.required' => 'Escribe el nombre de la categoría.',
            'name.unique' => 'Ya existe una categoría con ese nombre.',
            'name.max' => 'El nombre puede tener hasta 100 caracteres.',
        ]);

        $category->fill($data)->save();

        return redirect()->route('admin.portfolio-categories.index')->with('status', 'Categoría guardada.');
    }

    public function destroy(PortfolioCategory $category): RedirectResponse
    {
        try {
            $deleted = PortfolioCategory::whereKey($category->id)->whereDoesntHave('works')->delete();
        } catch (ForeignKeyConstraintViolationException) {
            $deleted = 0;
        }

        if (! $deleted) {
            return back()->withErrors(['category' => 'Reasigna los trabajos de esta categoría antes de eliminarla.']);
        }

        return redirect()->route('admin.portfolio-categories.index')->with('status', 'Categoría eliminada.');
    }
}
