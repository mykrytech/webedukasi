<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $articles = Article::published()
            ->when($category, fn ($query) => $query->category($category))
            ->orderBy('order')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Article::categoryLabels();

        return view('pages.belajar.index', compact('articles', 'categories', 'category'));
    }

    public function show(Article $article)
    {
        abort_unless($article->is_published, 404);

        $article->increment('views');

        $relatedArticles = Article::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->take(3)
            ->get();

        return view('pages.belajar.show', compact('article', 'relatedArticles'));
    }

    public function threeR()
    {
        $articles = Article::published()->category('3r')->orderBy('order')->get();

        return view('pages.belajar.3r', compact('articles'));
    }

    public function howToSort()
    {
        $articles = Article::published()->category('cara_memilah')->orderBy('order')->get();

        return view('pages.belajar.cara-memilah', compact('articles'));
    }
}
