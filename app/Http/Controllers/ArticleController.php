<?php

namespace App\Http\Controllers;

use App\DataTables\ArticleDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Repositories\ArticleRepository;
use App\Http\Controllers\AppBaseController;
use Flash;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\View\View;
use Response;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;


class ArticleController extends AppBaseController
{
    /** @var  ArticleRepository */
    private $articleRepository;

    public function __construct(ArticleRepository $articleRepo)
    {
        $this->articleRepository = $articleRepo;
    }

    /**
     * Display a listing of the Article.
     *
     * @param ArticleDataTable $articleDataTable
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function index(ArticleDataTable $articleDataTable)
    {
        return $articleDataTable->render('articles.index');
    }

    /**
     * Show the form for creating a new Article.
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function create()
    {
        $categories = Category::pluck('name', 'id')->toArray();
        $tags = Tag::all();

        return view('articles.create', compact('categories', 'tags'));

    }

    /**
     * Store a newly created Article in storage.
     *
     * @param CreateArticleRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function store(CreateArticleRequest $request)
    {
        $input = $request->all();

        $request->validate(['image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:8192']);
        if($request->hasFile('image')){
            // Assignation du fichier á une variable
            $file = $request->image;
            // Recupération de l'extension du fichier
            $extension = $file->extension();
            // Nommage du fichier
            $filename = 'article_image_'.time().'.'. $extension;
            // Définir le chemin du dossier de stockage du fichier
            $fileDestination = public_path(). '/uploads/images_articles';

            if($file->move($fileDestination, $filename)){
                $path = '/uploads/images_articles/'. $filename;
                $input['image_path'] = $path;
            }
        }


        $article = $this->articleRepository->create($input);

        if($article){
            $article->tags()->attach($request->tags);
        }

        Flash::success('Article saved successfully.');

        return redirect(route('articles.index'));
    }

    /**
     * Display the specified Article.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function show($id)
    {
        $article = $this->articleRepository->find($id);

        if (empty($article)) {
            Flash::error('Article not found');

            return redirect(route('articles.index'));
        }

        return view('articles.show')->with('article', $article);
    }

    /**
     * Show the form for editing the specified Article.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function edit($id)
    {
        // $article = $this->articleRepository->find($id);

        // if (empty($article)) {
        //     Flash::error('Article not found');

        //     return redirect(route('articles.index'));
        // }

        // return view('articles.edit')->with('article', $article);

        $categories = Category::pluck('name', 'id')->toArray();
        $article = Article::findOrFail($id);
        $tags = Tag::all();
        // dd($article->tags);
        $articleTags = $article->tags;
        $articleTagsID = [];
        foreach ($articleTags as $item) {
            array_push($articleTagsID,$item->id);
        }
        // dd($articleTags);
        return view('articles.edit', compact('categories', 'article', 'tags', 'articleTags', 'articleTagsID'));

    }

    /**
     * Update the specified Article in storage.
     *
     * @param  int              $id
     * @param UpdateArticleRequest $request
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function update($id, UpdateArticleRequest $request)
    {
        // $article = $this->articleRepository->find($id);

        // if (empty($article)) {
        //     Flash::error('Article not found');

        //     return redirect(route('articles.index'));
        // }

        // $article = $this->articleRepository->update($request->all(), $id);

        // Flash::success('Article updated successfully.');

        // return redirect(route('articles.index'));

        $article = Article::findOrFail($id);
        $article->title = $request->title;
        $article->content = $request->content;
        $article->category_id = $request->category_id;
        $request->validate(['image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:8192']);
        if($request->hasFile('image')){
            // Assignation du fichier á une variable
            $file = $request->image;
            // Recupération de l'extension du fichier
            $extension = $file->extension();
            // Nommage du fichier
            $filename = 'article_image_'.time().'.'. $extension;
            // Définir le chemin du dossier de stockage du fichier
            $fileDestination = public_path(). '/uploads/images_articles';

            if($file->move($fileDestination, $filename)){
                $oldPath = null;
                if(!is_null($article->image_path)){
                    $oldPath = public_path(). $article->image_path;
                }
                $path = '/uploads/images_articles/'. $filename;
                $article->image_path = $path;
                if($oldPath && is_file($oldPath) && dirname(realpath($oldPath)) === realpath($fileDestination)){
                    unlink($oldPath);
                }
            }
        }
        $article->save();

        // On utilise ici la méthode sync pour synchroniser la gestion des données relationnelles dans la table pivot
        // La methode sync met à jour la table pivot par rapport aux données envoyées dans la requête
        $article->tags()->sync($request->tags);

        if($article){
            return redirect(route('articles.index'))->with('message', 'Article modifié avec succès');
        }else{
            return redirect()->back()->withInput()->withErrors();
        }

    }

    /**
     * Remove the specified Article from storage.
     *
     * @param  int $id
     *
     * @return Response|Factory|RedirectResponse|Redirector|View
     */
    public function destroy($id)
    {
        $article = $this->articleRepository->find($id);

        if (empty($article)) {
            Flash::error('Article not found');

            return redirect(route('articles.index'));
        }

        $this->articleRepository->delete($id);

        Flash::success('Article deleted successfully.');

        return redirect(route('articles.index'));
    }

    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function upload(Request $request)
    {
        if($request->hasFile('upload')) {
            $request->validate(['upload'=>'required|image|mimes:jpg,jpeg,png,webp|max:8192']);
            $originName = $request->file('upload')->hashName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->extension();
            $fileName = $fileName.'_'.time().'.'.$extension;
        
            $request->file('upload')->move(public_path('images'), $fileName);
   
            $CKEditorFuncNum = (int) $request->input('CKEditorFuncNum');
            $url = asset('images/'.$fileName); 
            $msg = 'Image uploaded successfully'; 
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
               
            @header('Content-type: text/html; charset=utf-8'); 
            echo $response;
        }
    }
}
