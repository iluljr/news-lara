<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * Display a single FAQ/article page.
     */
    public function show(string $slug): View
    {
        $faq = Faq::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $related = Faq::query()
            ->where('is_published', true)
            ->whereKeyNot($faq->getKey())
            ->when(
                $faq->category,
                fn ($query) => $query->where('category', $faq->category)
            )
            ->orderByDesc(DB::raw('COALESCE(published_at, created_at)'))
            ->limit(4)
            ->get();

        return view('faqs.show', [
            'faq' => $faq,
            'related' => $related,
        ]);
    }
}
