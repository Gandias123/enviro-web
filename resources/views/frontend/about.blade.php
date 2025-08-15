@extends('frontend.base_layout')

@push('meta')
    <title>{{ 'Raga Sport - About Us' }}</title>

    <meta name="title" content="{{ \CustomHelp::metatag()['meta_title'] }}" />
    <meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
    <meta name="description" content="{{ $common['description'] }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ $common['description'] }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="{{ isset($image) ? asset('/media/') . '/' . $image : null }}">

    <meta property="twitter:description" content="{{ $common['description'] }}">
    <meta property="twitter:url" content="{{ request()->path() }}">
    <meta property="twitter:image" content="{{ isset($image) ? asset('/media/') . '/' . $image : null }}">
    <!-- End meta data -->

    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ \CustomHelp::metatag()['fb_pixel_id'] }}');
        fbq('track', 'PageView');
    </script>
@endpush

@section('content')
    <div class="home-slider slide-animate owl-carousel owl-theme show-nav-hover nav-big mb-2 text-uppercase"
        data-owl-options="{
    'loop': false
}">
        <div class="home-slide home-slide1 banner" style="height: 300px!important">
            <img class="slide-bg" src="{{ asset('/media/') . '/' . $banner }}" width="1903" height="499"
                alt="slider image" style="height: inherit!important">
            <div class="overlay-slider"></div>
            <div class="container d-flex align-items-center text-center">
                <div class="banner-layer appear-animate" data-animation-name="fadeInUpShorter"
                    style="left: 0px!important; right: 0px!important;">
                    <h1 class="mb-3 text-white" style="font-weight: 600">About Us</h1>
                </div>
                <!-- End .banner-layer -->
            </div>
        </div>
    </div>

    <div class="container">
        <section class="about mb-5">
            <div class="row mb-4 mt-3">
                <div class="col-md-6">
                    <h2 style="line-height: 7rem">Profil <span class="text-primary">Enviro</span></h2>
                    <div class="content-history">
                        {!! isset($common) ? $common['description'] : '' !!}
                    </div>
                </div>
                <div class="col-md-6 content-col-2-about mt-1">
                    <img class="image-about" src="{{ asset('frontend/assets/images/about-thumbnail.jpg') }}"
                        alt="product" />
                </div>
            </div>
        </section>

        <section class="vision mt-4 mb-5">
            <h4 class="title-decorate text-center text-dark d-flex align-items-center">VISI MISI</h4>
            <div class="row mb-3 mt-4">
                <div class="col-md-6 content-col-2-about">
                    <div class="row">
                        <div class="col-6 col-sm-4 col-md-6">
                            <img class="image-about-1" src="{{ asset('frontend/assets/images/about1.jpg') }}"
                                alt="product" />
                        </div>
                        <div class="col-6 col-sm-4 col-md-6">
                            <img class="image-about-2" src="{{ asset('frontend/assets/images/about2.jpg') }}"
                                alt="product" />
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6 col-sm-4 col-md-6">
                            <img class="image-about-2" src="{{ asset('frontend/assets/images/about3.jpg') }}"
                                alt="product" />
                        </div>
                        <div class="col-6 col-sm-4 col-md-6">
                            <img class="image-about-1" src="{{ asset('frontend/assets/images/about4.jpg') }}"
                                alt="product" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mt-1">
                    <div class="content-history">
                        {!! isset($common) ? $common['visi_misi'] : '' !!}
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="team-section mt-4">
        <div class="team-section container">
            <h4 class="title-decorate text-center text-dark d-flex align-items-center">OUR <span class="text-primary pl-2">TEAM</span></h4>
            <div class="row justify-content-center mt-1">
                <div class="col-6 col-lg-3 col-md-4">
                    <div class="card card-team shadow">
                        <img style="height: 200px; object-fit: contain;" src="{{ asset('frontend/assets/images/team/team1.jpg') }}" class="card-img-top" alt="Image">
                        <div class="card-body">
                          <h4 class="card-title text-dark">Dery</h4>
                          <p class="card-text">Cust. Relationship Management</p>
                        </div>
                      </div>
                </div>
                <div class="col-6 col-lg-3 col-md-4">
                    <div class="card card-team shadow">
                        <img style="height: 200px; object-fit: contain;" src="{{ asset('frontend/assets/images/team/team2.jpg') }}" class="card-img-top" alt="Image">
                        <div class="card-body">
                          <h4 class="card-title text-dark">Ajeng</h4>
                          <p class="card-text">Sales Leader</p>
                        </div>
                      </div>
                </div>
                <div class="col-6 col-lg-3 col-md-4">
                    <div class="card card-team shadow">
                        <img style="height: 200px; object-fit: contain;" src="{{ asset('frontend/assets/images/team/team2.jpg') }}" class="card-img-top" alt="Image">
                        <div class="card-body">
                          <h4 class="card-title text-dark">Ilham</h4>
                          <p class="card-text">Sales Officier</p>
                        </div>
                      </div>
                </div>
                <div class="col-6 col-lg-3 col-md-4">
                    <div class="card card-team shadow">
                        <img style="height: 200px; object-fit: contain;" src="{{ asset('frontend/assets/images/team/team2.jpg') }}" class="card-img-top" alt="Image">
                        <div class="card-body">
                          <h4 class="card-title text-dark">Serena</h4>
                          <p class="card-text">Admin Logistic</p>
                        </div>
                      </div>
                </div>
            </div><!-- End .row -->
        </div>
    </section> --}}
    </div>
@endsection
