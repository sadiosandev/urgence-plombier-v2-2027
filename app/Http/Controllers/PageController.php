<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\ContactNotification;
use App\User;
use App\Models\Ville;
use App\Models\VilleImage;
use App\Models\Article;
use Auth;

class PageController extends Controller{

    public function onLogin(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email'=>__('auth.failed')]);
    }

    public function indexDashboard()
    {
        return view('dashboard');
    }

    public function onSendContailEmail(Request $request){
        // urgencepcs34@gmail.com
        $request->validate([
            'name' => 'required|string|max:90',
            'phone' => 'required|string|min:6|max:30',
            'comment' => 'required|string|max:2000',
        ]);
        $newUser =  (new User)->forceFill([
            'user_fullname' => 'Urgence Plomberie 34',
            'email' => 'knfree99@gmail.com'
        ]);
        $infos = new \stdClass();
        $infos->name = $request->name;
        $infos->phone = $request->phone;
        $infos->message = $request->comment;

        $newUser->notify(new ContactNotification($infos));

        $response = [
            'success' => true,
            'message' => 'Email send successfully'
        ];
        return response()->json($response, 200);
    }

    public function onGetVillePart($slug)
    {
        $villes = Ville::with(['ville_images'])->get();
        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();

        if($slug != 'montpellier'){
            $villeInfos = Ville::findBySlug($slug);
            abort_unless($villeInfos, 404);
            $villeImages = $villeInfos->ville_images;
            return view('home', compact('villeInfos', 'villeImages', 'villes', 'articles'));
        }
        // 

        

        return view('home', compact('villes', 'articles'));
    }

    public function onGetPlomberiePage($slug)
    {
        $villes = Ville::with(['ville_images'])->get();
        if($slug != 'montpellier'){
            $villeInfos = Ville::findBySlug($slug);
            abort_unless($villeInfos, 404);
            $villeImages = $villeInfos->ville_images;
            return view('plomberie.index', compact('villeInfos', 'villeImages', 'villes'));
        }
        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();
        return view('plomberie.index', compact('villes', 'articles'));
    }

    public function onGetSerrureriePage($slug)
    {
        $villes = Ville::with(['ville_images'])->get();
        if($slug != 'montpellier'){
            $villeInfos = Ville::findBySlug($slug);
            abort_unless($villeInfos, 404);
            $villeImages = $villeInfos->ville_images;
            return view('serrurerie.index', compact('villeInfos', 'villeImages', 'villes'));
        }
        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();
        return view('serrurerie.index', compact('villes', 'articles'));
    }

    public function onGetChauffagePage($slug)
    {
        $villes = Ville::with(['ville_images'])->get();
        if($slug != 'montpellier'){
            $villeInfos = Ville::findBySlug($slug);
            abort_unless($villeInfos, 404);
            $villeImages = $villeInfos->ville_images;
            return view('chauffage.index', compact('villeInfos', 'villeImages', 'villes'));
        }
        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();
        return view('chauffage.index', compact('villes', 'articles'));
    }

    public function onGetPageAPropos()
    {
        $villes = Ville::with(['ville_images'])->get();
        $articles = Article::orderBy('created_at', 'desc')->orderBy('id', 'desc')->take(4)->get();
        return view('apropos.index', compact('villes', 'articles'));
    }
}