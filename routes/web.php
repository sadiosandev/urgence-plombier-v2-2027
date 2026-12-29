<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'HomeController@index');
Route::get('urgence/serrurerie-depannage-montpellier', 'PageController@onGetSerrureriePage')->defaults('slug', 'montpellier');
Route::get('urgence/plomberie-depannage-montpellier', 'PageController@onGetPlomberiePage')->defaults('slug', 'montpellier');

Route::post('administrator-login-request', [
    'middleware' => 'throttle:8,1',
    'uses' => 'PageController@onLogin',
    'as' => 'administrator.login.request'
]);

// Route::get('/{ville}', function(){
//     return view('home', compact('ville'));
// });
Route::get('/services/{ville}', 'PageController@onGetVillePart');

Route::get('/urgence/plomberie-depannage/{slug}', [
    'uses' => 'PageController@onGetPlomberiePage',
    'as' => 'details.plomberie'
]);

Route::get('/urgence/chauffage-depannage/{slug}', [
    'uses' => 'PageController@onGetChauffagePage',
    'as' => 'details.chauffage'
]);

Route::get('/urgence/serrurerie-depannage/{slug}', [
    'uses' => 'PageController@onGetSerrureriePage',
    'as' => 'details.serrurerie'
]);

Route::get('/urgence/a-propos-urgence-plomberie-chauffage-serrurerie', [
    'uses' => 'PageController@onGetPageAPropos',
    'as' => 'details.urgence.pcs'
]);

Route::get('/urgence/nous-contacter', function(){
    return view('contact.index');
})->name('contact');

Route::post('sending-contact-email', [
    'as' => 'sending.contact.email',
    'uses' => 'PageController@onSendContailEmail'
]);


Auth::routes(['register'=>false]);

Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::resource('articles', 'ArticleController');
    Route::resource('villes', 'VilleController');
    Route::resource('villeImages', 'VilleImageController');
    Route::resource('categories', 'CategoryController');
    Route::resource('tags', 'TagsController');
    Route::post('ckeditor/upload', 'ArticleController@upload')->name('ckeditor.upload');
    Route::get('/dashboard', [
        'uses' => 'PageController@indexDashboard',
        'as' => 'dashboard'
    ]);
});



Route::get('blog-plombier-serrurier-montpellier', [
    'as' => 'blog.index',
    'uses' => 'BlogController@index'
]);

Route::get('blog-article/{slug}', [
    'as' => 'blog.show.article',
    'uses' => 'BlogController@showArticleBySlug'
]);
Route::view('/conseils', 'atelier', ['page' => 'guide']);
Route::view('/tarifs', 'atelier', ['page' => 'prix']);
