<div id="reviews-section" class="reviews-section">
    <div class="section secondary-section">
        <div class="container">
            <div class="title">
                <h3 class="">Plombier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }} - Serrurier {{ isset($villeInfos) ? $villeInfos->ville_name : ' Montpellier' }}</h3>
                <h4 class="why-choosed-us-title in-withe-bg">Vous avez besoin d'un plombier à {{ isset($villeInfos) ? $villeInfos->ville_name. ' et alentours' : ' Montpellier et alentours' }} ? <br /> Faites comme nos clients satisfaits.</h4> 
                <div class="call-us-btn-container">
                    <a class="call-us-btn" href="tel:0646217592">
                        <i class="fas fa-headset"></i>&nbsp;
                        <span class="call-us-btn-label">06 46 21 75 92</span>
                    </a>
                </div>

                <div class="reviews-section-container">
                    <div class="reviews content-body">
                        {{-- <div id="google-reviews"></div> --}}
                        <div class="reviews-infos-image-container">
                            <img src="/images/app-seo-image.svg" alt="Plombier ou Serrurier à Montpellier" class="reviews-infos-seo-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
