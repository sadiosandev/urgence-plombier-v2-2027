<div class="navbar">
    <div class="navbar-inner">
        <div class="container">
            <a href="#" class="brand">
                <img src="/images/logo-v4.svg" width="120" height="40" alt="Logo" />
                <!-- This is website logo -->
            </a>
            <!-- Navigation button, visible on small resolution -->
            <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                <i class="icon-menu"></i>
            </button>
            <!-- Main navigation -->
            <div class="nav-collapse collapse pull-right" id="">
                <ul class="nav" id="top-navigation">
                    <li class="active"><a class="page-navbar-item" href="/">Accueil</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.plomberie', $villeInfos->slug)  : route('details.plomberie', 'montpellier') }}">Plomberie</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.serrurerie', $villeInfos->slug) : route('details.serrurerie', 'montpellier') }}">Serrurerie</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.chauffage', $villeInfos->slug) : route('details.chauffage', 'montpellier') }}">Chauffage</a></li>
                    <li><a class="page-navbar-item" href="{{ route('details.urgence.pcs') }}">A Propos</a></li>
                    <li><a class="page-navbar-item" href="{{ route('blog.index') }}">Blog</a></li>
                </ul>
            </div>
            <!-- End main navigation -->
        </div>
    </div>
</div>