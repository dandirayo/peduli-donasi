<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::with(['user']);

        return view('artikelList', [
            'articles' => $articles->paginate(6)->withQueryString()
        ]);
    }

    public function show(Request $request)
    {
        $id = $request->get('id');
        $article = Article::with(['user'])->find($id);

        if ($article === null) {
            abort(404);
        }

        $otherArticles = Article::where('id', '!=', $id)->inRandomOrder()->take(6)->get();

        return view('artikelDetail', [
            'article' => $article,
            'otherArticles' => $otherArticles
        ]);
    }
}
