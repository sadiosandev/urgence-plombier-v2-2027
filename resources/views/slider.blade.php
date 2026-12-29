        <!-- Start home section -->
        <div id="home">
            <!-- Start cSlider -->
            <div id="da-slider" class="da-slider">
                {{-- <div class="triangle"></div> --}}
                <!-- mask elemet use for masking background image -->
                <div class="mask"></div>
                <!-- All slides centred in container element -->
                <div class="container">
                    <!-- Start first slide -->
                    <div class="da-slide slide1">
                        <h1 class="fittext2">PLOMBERIE</h1>
                        <h2>URGENCE PLOMBIER MONTPELLIER</h2>
                        <p>Notre métier de plombier nous confronte à toute réparation de fuite, de débouchage WC, évier à Montpellier
                            et aux alentours.       </p>
                        <a class="da-link button">CONTACTEZ NOUS AU 06 46 21 75 92</a>
                        <div class="da-img">
                            <!-- <img src="images/slide_plomberie.png" alt="image01" width="320"> -->
                            <i class="fas fa-wrench fa-10x"></i>
                        </div>
                    </div>
                    <!-- End first slide -->
                    <!-- Start second slide -->
                    <div class="da-slide slide2">
                        <h1>CHAUFFAGE</h1>
                        <h2>URGENCE CHAUFFAGE MONTPELLIER</h2>
                        <p>Notre métier de plombier chauffagiste nous impose d'être capable d'effectuer des changements de ballons 
                            d'eau chaude électrique ou à gaz, des remises en route de chaudière ou de central de chaleur
                        </p>
                        <a class="da-link button">CONTACTEZ NOUS AU 06 46 21 75 92</a>
                        <div class="da-img">
                            <!-- <img src="images/slide_chauffage.png" width="320" alt="image02"> -->
                            <i class="fas fa-fire fa-10x"></i>
                        </div>
                    </div>
                    <!-- End second slide -->
                    <!-- Start third slide -->
                    <div class="da-slide slide3">
                        <h1>SERRURERIE</h1>
                        <h2>URGENCE SERRURIER MONTPELLIER</h2>
                        <p>La maîtrise de notre métier de serrurier nous confronte à toute ouverture de porte, au changement et à la réparation de serrure.
                           Nous intervenons d'urgence dans les 45 minutes, 24 heures sur 24, 7 jours sur 7 à {{ isset($v) ? $v : ' Montpellier et aux alentours' }} .
                        </p>
                        <a class="da-link button">CONTACTEZ NOUS AU : 06 46 21 75 92</a>
                        <div class="da-img">
                            <!-- {{HTML::image('images/slide_serrurerie.png', 'serrure', array('width'=>'320', 'height'=>'1020')) }} -->
                            <i class="fas fa-unlock-alt fa-10x"></i>
                        </div>
                    </div>
                    <!-- Start third slide -->
                    <!-- Start cSlide navigation arrows -->
                    <div class="da-arrows">
                        <span class="da-arrows-prev"></span>
                        <span class="da-arrows-next"></span>
                    </div>
                    <!-- End cSlide navigation arrows -->
                </div>
            </div>
        </div>
        <!-- End home section -->