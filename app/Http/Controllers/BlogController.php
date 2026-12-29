<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Ville;

class BlogController extends AppBaseController
{
    //
    public function index()
    {
        $articles = Article::with(['category', 'tags'])->orderBy('id', 'desc')->paginate(10);
        $villes = Ville::with(['ville_images'])->get();

        return view('blog.index', compact('articles', 'villes'));
    }

    public function showArticleBySlug($slug)
    {
        $article = Article::findBySlug($slug);
        $villes = Ville::with(['ville_images'])->get();

        // dd($article);

        abort_unless($article, 404);
        return view('blog.show', compact('article', 'villes'));
    }

    public function onGetArticleOnHomepage()
    {
        
    }
}
