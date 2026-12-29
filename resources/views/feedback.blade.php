<!-- Contact section start -->
<div id="contact" class="contact">
    <div class="section secondary-section">
        {{-- <div class="triangle"></div> --}}
        <div class="container">
            <div class="title">
                <h3 class="">Plombier - Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }} : Nos Engagements</h3>

                <h4 class="numurge">
                    {{-- <i class="fas fa-mobile-alt"></i> --}}
                    <span class="call-us">Appelez-nous au </span>
                    <span>06 46 21 75 92</span>
                </h4>

                <div class="row plomberie-image-row">
                    <img src="/images/pages-images/accueil/urgence_serrurerie_one.jpg" alt="Dépannage Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }} " class="plomberie-image-item">
                    <img src="/images/pages-images/accueil/urgence_serrurerie_two.jpg" alt="Dépannage Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }}" class="plomberie-image-item">
                    <img src="/images/pages-images/accueil/urgence_serrurerie_three.jpg" alt="Dépannage Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }}" class="plomberie-image-item">
                </div>

                <p class="">URGENCE <strong>Plombier Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }}</strong> est une entreprise de <a href="https://intervention-plombier-serrurier24h.fr/">plomberie, chauffagiste et 
                    serrurier qui est à votre service</a> <strong>24 heures/24 et 7 jours/7 à {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }} et aux alentours. </strong>
                </p>
            </div>
            <h3 class="service2 text-center alert alert-danger home-keys">
                Spécialiste tout débouchage, toutes canalisations 24h/24, 7j/7
            </h3>
        </div>

        <div class="map-wrapper">
            <div class="map-canvas" id="maps">
                <img src="{{ asset('images/upcs.png') }}" alt="Urgence Plombier pas cher Montpellier 24h/24 7j/7" class="img-maps">
        </div>

    </div>
    <div class="cachet-container fdback-cachet">
        <img src="/images/cachet-depannage.png" class="cachet-depannage" alt="Plombier Montpellier 7j/7 - 24H/24" />
    </div>
</div>