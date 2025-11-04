<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public FAQ landing page.
     */
    public function __invoke(Request $request): View
    {
        $category = $request->string('category')->trim()->value() ?: null;

        $articlesQuery = Faq::query()
            ->where('is_published', true)
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderByDesc(DB::raw('COALESCE(published_at, created_at)'))
            ->orderByDesc('id');

        $featured = (clone $articlesQuery)->first();

        $latest = (clone $articlesQuery)
            ->when($featured, fn ($query) => $query->whereKeyNot($featured->getKey()))
            ->limit(6)
            ->get();

        $categories = Faq::query()
            ->select('category')
            ->selectRaw('count(*) as total')
            ->where('is_published', true)
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return view('home', [
            'featured' => $featured,
            'latest' => $latest,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }
}
