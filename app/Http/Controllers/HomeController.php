<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ville;
use App\Models\VilleImage;
use App\Models\Article;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $villes = Ville::with(['ville_images'])->get();

        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();
        // dd($villes);
        return view('home', compact('villes', 'articles'));
    }
}
