<div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>
  
    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active slide-item">
        <img loading="lazy" src="{{ isset($villeInfos) ? url($villeImages[0]->path): '/images/sliders/urgence-plomberie-serrurerie-1.jpeg'}}" alt="Urgence Plomberie Montpeller 7j/7 - 24H/24">
        <div class="slide-content-container">
            <div class="slide-left-side">
                <div class="left-side-content">
                    <h1 class="fittext2">🔧 Plombier {{ isset($villeInfos) ? strtoupper($villeInfos->ville_name): ' MONTPELLIER' }} – Réparation Fuites & Débouchage Urgence</h1>
                    <div class="text-styling">
                        <strong>
                            Pourquoi Choisir Urgence Dépannage Plomberie Serrurier Montpellier, Votre Plombier à {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }} ?
                        </strong>
                        <ul class="why-ul-list">
                            <div>✅ Fuites d'eau (mur, sol, robinet)</div>
                            <div>✅ Débouchage WC / évier (sans produits corrosifs)</div>
                            <div>✅ Urgences 7j/7 avec diagnostic gratuit</div>
                        </ul>
                    </div>
                    <a href="tel:+33646217592" class="da-link button">📞 Contactez-nous au 06 46 21 75 92</a>
                </div>
            </div>
            <div class="slide-right-side">
                <div class="right-side-content">
                    <div class="da-img">
                        <!-- <img src="images/slide_plomberie.png" alt="image01" width="320"> -->
                        <i class="fas fa-wrench fa-10x"></i>
                    </div>
                </div>
            </div>
        </div>
      </div>

      <div class="item slide-item">
        <img loading="lazy" src="{{ isset($villeInfos) ? url($villeImages[2]->path) : '/images/sliders/urgence-plomberie-serrurerie-3.jpeg'}}" alt="Urgence Serrurerie Montpeller 7j/7 - 24H/24">
        <div class="slide-content-container">
            <div class="slide-left-side">
                <div class="left-side-content">
                    <h1 class="fittext2">🔓 Serrurier {{ isset($villeInfos) ? strtoupper($villeInfos->ville_name): ' MONTPELLIER' }} 24/7 - Intervention Urgence en 45min Max</h1>
                    <div class="text-styling">
                        <strong>
                            Experts en dépannage serrurerie, nous maîtrisons :
                        </strong>
                        <ul class="why-ul-list">
                            <div>✅ Ouverture de porte sans dégradation</div>
                            <div>✅ Changement de serrure (toutes marques)</div>
                            <div>✅ Dépannage de rideaux métalliques</div>
                            <div>🚨 Intervention express 24h/24 - 7j/7 dans {{ isset($villeInfos) ? strtoupper($villeInfos->ville_name): ' MONTPELLIER' }} et sa région</div>
                        </ul>
                    </div>
                    <div class="text-styling">
                        🚪 Bloqué devant votre porte à Montpellier ? Nos serruriers agréés interviennent en moins de 45 minutes, 24h/24 ! Prix fixes - Pas de surprise
                    </div>
                    <a href="tel:+33646217592" class="da-link button">📞 Contactez-nous au 06 46 21 75 92</a>
                </div>
            </div>
            <div class="slide-right-side">
                <div class="right-side-content">
                    <div class="da-img">
                        <i class="fas fa-unlock-alt fa-10x"></i>
                    </div>
                </div>
            </div>
        </div>
      </div>
  
      <div class="item slide-item">
        <img loading="lazy" src="{{ isset($villeInfos) ? url($villeImages[1]->path) : '/images/sliders/urgence-plomberie-serrurerie-2.jpeg'}}" alt="Urgence Chauffage Montpeller 7j/7 - 24H/24">
        <div class="slide-content-container">
            <div class="slide-left-side">
                <div class="left-side-content">
                    <h1 class="fittext2">🔥 Chauffagiste {{ isset($villeInfos) ? strtoupper($villeInfos->ville_name): ' MONTPELLIER' }} 24/7 - Dépannage & Installation Urgence</h1>

                    <div class="text-styling">
                        <strong>
                            Spécialistes en chauffage et eau chaude, nous intervenons pour :
                        </strong>
                        <ul class="why-ul-list">
                            <div>✅ Remplacement de ballons (électrique/gaz)</div>
                            <div>✅ Dépannage de chaudières (toutes marques)</div>
                            <div>✅ Entretien de chaudières (toutes marques)</div>
                            <div>✅ Dépannage de radiateurs (toutes marques)</div>
                            <div>✅ Dépannage de chauffe-eaux (toutes marques)</div>
                            <div>🚨 Intervention express 24h/24 - 7j/7 dans {{ isset($villeInfos) ? strtoupper($villeInfos->ville_name): ' MONTPELLIER' }} et sa région</div>
                        </ul>
                    </div>
                    
                    <a href="tel:+33646217592" class="da-link button">📞 Contactez-nous au 06 46 21 75 92</a>
                </div>
            </div>
            <div class="slide-right-side">
                <div class="right-side-content">
                    <div class="da-img">
                        <!-- <img src="images/slide_chauffage.png" width="320" alt="image02"> -->
                        <i class="fas fa-fire fa-10x"></i>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  
    <!-- Left and right controls -->
    {{-- <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
      <span class="sr-only">Next</span>
    </a> --}}
</div>