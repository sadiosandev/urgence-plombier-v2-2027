<!-- Footer section start -->
        <div class="footer wow fadeInRight">

          <p>&copy; <?php echo date('Y'); ?> Copyrights Urgence Plomberie, Chauffage, Serrurerie - Montpellier | <a data-scroll data-options='{ "easing": "easeInQuad" }'  href="{{ isset($villeInfos) ? url('/') : '#myCaroussel'}}">Accueil</a> |
            <a data-scroll data-options='{ "easing": "easeInQuad" }' href="#service">Nos Services</a> |
            <a data-scroll data-options='{ "easing": "easeInQuad" }' href="#about">Qui nous sommes ?</a> |
            <a href="#price">Nos prix</a> |
            <a href="#contact">Charte Urgence</a> | 
            <a href="{{ isset($villeInfos) ? route('details.plomberie', $villeInfos->slug) : route('details.plomberie', 'montpellier') }}">Plomberie</a> | 
            <a href="{{ isset($villeInfos) ? route('details.chauffage', $villeInfos->slug) : route('details.chauffage', 'montpellier') }}">Chauffage</a> | 
            <a href="{{ isset($villeInfos) ? route('details.serrurerie', $villeInfos->slug) : route('details.serrurerie', 'montpellier') }}">Serrurerie</a> | 
            <a href="{{ route('blog.index') }}">Blog</a>
          </p>

          <div class="social-media-container">
            <h2 class="social-media-title">Suivez-nous</h2>
            <div class="social-media-item-container">
              <a href="https://www.facebook.com/plombierSerrurierChauffagisteMontpellier" class="social-media-item-link" target="_blank" >
                <img loading="lazy" src="https://img.icons8.com/ios/50/3b5998/facebook-new.png" alt="Facebook" class="social-icon" />
              </a>
            </div>
            <div class="social-media-item-container">
              <a href="https://www.youtube.com/channel/UCGTrjblccj3VWnk_53cgHGA" class="social-media-item-link" target="_blank">
                <img loading="lazy" src="https://img.icons8.com/ios/50/c4302b/youtube-play--v1.png" alt="Youtube" class="social-icon" />
              </a>
            </div>
          </div>
          <small id="author">Par <a href="http://nahawa.click" target= "new" style="color: #fff;">SadiosangPro</a></small>
          <div class="ast-small-footer-section ast-small-footer-section-2">
            <div class="footer-primary-navigation">
              <ul id="menu-footer-menu" class="nav-menu">
                @if (!$villes->isEmpty())
                    @foreach ($villes as $item)
                      @if ($item->is_plomberie == true || $item->is_plomberie == 1)
                        <li id="menu-item-{{ $item->id }}" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-{{ $item->id }}">
                          <a href="{{ url('/services/'. $item->slug) }}">{{ $item->link_label }}</a>
                        </li>
                      @endif
                    @endforeach
                @endif
                <hr />
                <div class="ast-small-footer-section ast-small-footer-section-2">
                  <div class="footer-primary-navigation">
                    <ul id="menu-footer-menu-2" class="nav-menu">
                      @if (!$villes->isEmpty())
                        @foreach ($villes as $item)
                          @if ($item->is_serrurerie == true || $item->is_serrurerie == 1)
                            <li id="menu-item-{{ $item->id }}" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-{{ $item->id }}">
                              <a href="{{ url('/services/'. $item->slug) }}">{{ $item->link_label }}</a>
                            </li>
                          @endif
                        @endforeach
                      @endif
                    </ul>
                  </div>
                </div> 
              
                </div>
          </div>
        </div>

        
        <!-- Footer section end -->
        <!-- ScrollUp button start -->
        <div class="scrollup">
            <a href="#">
                <i class="icon-up-open"></i>
            </a>
        </div>
        <!-- ScrollUp button end -->
        <!-- Include javascript -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.js"></script>
        <script type="text/javascript" src="/js/jquery.js"></script>
        <script type="text/javascript" src="/js/bootstrap.js"></script>
        <script type="text/javascript" src="/js/jquery.mixitup.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
        <script type="text/javascript" src="/js/wow.min.js"></script>
        <script type="text/javascript" src="/js/modernizr.custom.js"></script>
        <script type="text/javascript" src="/js/jquery.bxslider.js"></script>
        <script type="text/javascript" src="/js/jquery.cslider.js"></script>
        <script type="text/javascript" src="/js/jquery.placeholder.js"></script>
        <script type="text/javascript" src="/js/jquery.inview.js"></script>
        <script type="text/javascript" src="/js/smoothscroll.min.js"></script>
        <script src="{{ asset('js/jquery.toast.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/lozad/dist/lozad.min.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&key=AIzaSyBxm-IN3qI_2erMlbYlyIbtg-9M4F9xg0w&libraries=places"></script>
        <script src="/js/main.js"></script>
        <!-- css3-mediaqueries.js for IE8 or older -->
        <!--[if lt IE 9]>
            <script src="js/respond.min.js"></script>
        <![endif]-->
        <script type="text/javascript" src="/js/app.js"></script>
        <script>
            new WOW().init();
        </script>
        <!-- <script>
              function initMap() {
                var uluru = {lat: 43.618321, lng: 3.846651};
                var map = new google.maps.Map(document.getElementById('map-canvas'), {
                  zoom: 15,
                  center: uluru
                });
                var marker = new google.maps.Marker({
                  position: uluru,
                  map: map
                });
              }
        </script> -->
        <!-- <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAqMB8qsuAJ_ow_LesBOzZ-VtOiIBz1ESM&callback=initMap">
        </script> -->

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-222809245-1"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'UA-222809245-1');
        </script>
