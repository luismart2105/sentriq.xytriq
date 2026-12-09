<?php

namespace App\Http\Controllers;

use App\Models\PortfolioCategory;
use App\Models\PortfolioWork;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $category = null;
        $filter = $request->query('categoria');

        if ($filter !== null) {
            abort_unless(is_string($filter) && ctype_digit($filter), 404);
            $category = PortfolioCategory::findOrFail($filter);
        }

        $works = PortfolioWork::query()
            ->where('is_published', true)
            ->when($category, fn (Builder $query) => $query->whereBelongsTo($category, 'category'))
            ->with(['category', 'cover'])
            ->latest('id')
            ->paginate(9);

        return view('portfolio.index', [
            'works' => $works->appends($category ? ['categoria' => $category->id] : []),
            'category' => $category,
            'categories' => PortfolioCategory::query()
                ->whereHas('works', fn (Builder $query) => $query->where('is_published', true))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(PortfolioWork $work): View
    {
        abort_unless($work->is_published, 404);

        return view('portfolio.show', ['work' => $work->load(['category', 'media'])]);
    }
}
