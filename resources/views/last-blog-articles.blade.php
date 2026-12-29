<div class="blog-page-container section primary-section" id="blog-section">
    
    <section id="list-blog-article-container">
        <div class="hblog-section-separator"></div>
        <div class="container list-blog-article-container">
            <div class="h-blog-infos-container">
                <h1 class="h-blog-section-title">Plombier, Serrurier Montpellier - Le blog</h1>
            <h2 class="h-blog-section-subtitle">Les derniers articles de notre blog</h2> 
            <div class="call-us-btn-container">
                <a class="call-us-btn" href="tel:0646217592">
                    <i class="fas fa-headset"></i>&nbsp;
                    <span class="call-us-btn-label">06 46 21 75 92</span>
                </a>
            </div>
            </div>
            <div class="row list-article-row">
                @if (!$articles->isEmpty())
                    @foreach ($articles as $article)
                        <div class="article-item-container">
                            <div class="image-container">
                                <img src="{{ url($article->image_path) }}" alt="{{ $article->title }}" class="img-responsive article-img">
                            </div>
                            <div class="article-content-container">
                                <h2 class="article-title"> {{ $article->title }} </h2>
                                <h3 class="category-name"> Categorie : {{ $article->category->name }} </h3>
                                <div class="article-intro">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($article->content), 200, $end='...') !!}
                                </div>
                                <div class="btn-plus-container">
                                    <a href="{{ route('blog.show.article', $article->slug) }}" class="btn-lire-plus">Lire</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="redirect-to-blog-container">
                        <div class="redirect-to-blog-link">
                            <a href="{{ route('blog.index') }}" class="redirect-to-blog">Voir tous nos articles</a>
                        </div>
                    </div>
                @else
                    <div class="empty-article-alert-container">
                        <div class="empty-article-alert">
                            Oupss! Aucun article disponible pour le moment
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>