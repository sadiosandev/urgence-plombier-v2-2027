<div class="navbar">
    <div class="navbar-inner">
        <div class="container">
            <a href="#" class="brand">
                <img src="/images/logo-v4.svg" alt="Logo Urgence Plomberie Serrurerie Chauffage Montpellier" />
                {{-- <h1 class="logo">Urgence Plomberie Serrurerie Chauffage Montpellier 34 7j/7 - 24H/24</h1> --}}
                <!-- This is website logo -->
            </a>
            <!-- Navigation button, visible on small resolution -->
            <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                <i class="icon-menu"></i>
            </button>
            <!-- Main navigation -->
            <div class="nav-collapse collapse pull-right" id="">
                <ul class="nav" id="top-navigation">
                    <li class="active"><a data-scroll data-options='{ "easing": "easeInQuad" }'  href="{{ isset($villeInfos) ? url('/') : '#home'}}">Accueil</a></li>
                    <li><a href="#price">Nos prix</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.plomberie', $villeInfos->slug) : route('details.plomberie', 'montpellier') }}">Plomberie</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.serrurerie', $villeInfos->slug) : route('details.serrurerie', 'montpellier') }}">Serrurerie</a></li>
                    <li><a class="page-navbar-item" href="{{ isset($villeInfos) ? route('details.chauffage', $villeInfos->slug) : route('details.chauffage', 'montpellier') }}">Chauffage</a></li>
                    <li><a class="page-navbar-item" href="{{ route('details.urgence.pcs') }}">A Propos</a></li>
                    <li><a data-scroll data-options='{ "easing": "easeInQuad" }' href="#blog-section">Blog</a></li>
                </ul>
            </div>
            <!-- End main navigation -->
        </div>
    </div>
</div>