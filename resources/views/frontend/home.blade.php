@extends('frontend.base_layout')

@push('meta')
    <title>{{ isset($common['title']) ? $common['title'] : 'Raga Sport - Home' }}</title>

    <meta name="title" content="{{ isset($meta_title) ? $meta_title->value : '' }}" />
    <meta name="keywords" content="{{ isset($meta_keyword) ? $meta_keyword->value : '' }}" />
    <meta name="description" content="{{ isset($meta_description) ? $meta_description->value : '' }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ isset($meta_description) ? $meta_description->value : '' }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="">

    <meta property="twitter:description" content="{{ isset($meta_description) ? $meta_description->value : '' }}">
    <meta property="twitter:url" content="{{ request()->path() }}">
    <meta property="twitter:image" content="">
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

@push('css')
    <style>
        /* Styling untuk modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        /* Tombol penutup modal */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <div class="home-slider slide-animate owl-carousel owl-theme show-nav-hover nav-big mb-2 text-uppercase"
        data-owl-options="{
    'loop': true
}">
        @foreach ($banner as $item)
            <!-- begin .home-slide -->
            <div class="home-slide home-slide1 banner">
                <img class="slide-bg" src="{{ asset('/media/' . $item->value) }}" width="1903" height="499"
                    alt="slider image">
                <div class="overlay-slider"></div>
                <div class="container d-flex align-items-center">
                    <div class="banner-layer appear-animate" data-animation-name="fadeInUpShorter">
                        <h2 class="text-transform-none mb-3">Welcome E-Booking Enviro</h2>
                        <h4 class="text-transform-none m-b-3">Pesan Ruangan Olahraga yang Ideal untuk Acara Anda Hari Ini!</h4>
                        <a href="{{ url('sport-center') }}" class="btn btn-primary btn-lg">Booking Now</a>
                    </div>
                    <!-- End .banner-layer -->
                </div>
            </div>
            <!-- End .home-slide -->
        @endforeach
    </div>
    <!-- End .home-slider -->

    <section class="search-section">
        <div class="container cta">
            <div class="cta-simple cta-border cta-bg red">
                <h3>Try It Now!</h3>
                <p>Download for free and join now. Enable Pro features from the app to get tips</p>
                <div class="pt-3">
                    <a href="{{ $common['url_appstore'] }}">
                        <img src="{{ asset('frontend/assets/images/logos/logo-appstore.png') }}" width="200px"
                            height="auto" style="display: inline" alt="" srcset="">
                    </a>
                    <a href="{{ $common['url_playstore'] }}">
                        <img src="{{ asset('frontend/assets/images/logos/logo-playstore.png') }}" width="200px"
                            height="auto" style="display: inline" alt="" srcset="">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="category-section container">
        <div class="d-lg-flex align-items-center appear-animate" data-animation-name="fadeInLeftShorter">
            <div class="">
                <h2 class="title title-underline divider">Daftar Sport Center</h2>
            </div>
            <div class="col justify-content-end d-flex">
                <a href="{{ route('sport-center') }}" class="sicon-title btn btn-primary"
                    style="color:white!important; border-radius: 30px">Lihat Semua<i class="fas fa-arrow-right"
                        style="color: white"></i></a>
            </div>
        </div>
        <h4 class="mb-2"><span class="text-primary">Sport Center</span> Terlaris</h4>
        <div class="row">
            @foreach ($sc_bestseller as $best)
                @if ($best['price'] != null)
                    <div class="col-6 col-sm-4 col-md-3 col-xl-5col mb-2">
                        <div class="product-default">
                            <figure>
                                <a href="{{ route('sport-center-detail', $best['slug']) }}">
                                    @if (isset($best['sc_gallery']))
                                        <img src="{{ asset('/media/' . $best['sc_gallery']->picture) }}" width="220"
                                            height="220" alt="product" />
                                    @else
                                        <img src="{{ asset('enviro/media/misc/image.png') }}"
                                            style="width: 150px!important; height: auto;" alt="product" class="mx-auto" />
                                    @endif
                                </a>
                            </figure>

                            <div class="product-details">
                                <h3 class="product-title" style="font-weight: 600; margin-bottom: 10px"> <a
                                        href="{{ route('sport-center-detail', $best['slug']) }}">{{ $best['name'] }}</a>
                                </h3>
                                <span style="padding-bottom: 10px">
                                    @if ($best['city_name'] != null)
                                        <i class="fas fa-map-pin pr-3"></i>{{ $best['city_name'] }}
                                    @endif

                                    @if ($best['avg_rate'])
                                        <i class="fa fa-star pl-2" style="color: gold"></i> {{ $best['avg_rate'] }}
                                    @endif
                                </span>
                                <span style="font-weight: normal; color: black;" class="pb-1"> Harga mulai
                                </span>

                                <span class="text-primary pb-3"
                                    style="font-weight: 600;font-size: larger;">{{ \CustomHelp::idr($best['price']) }}</span>

                                <div class="product-action">
                                    <a href="{{ route('sport-center-detail', $best['slug']) }}"
                                        class="btn-icon btn-add-cart btn-primary"><i
                                            class="fa fa-arrow-right"></i><span>Detail</span></a>
                                </div>
                            </div><!-- End .product-details -->
                        </div>
                    </div><!-- End .col-sm-4 -->
                @endif
            @endforeach

        </div><!-- End .row -->

        <h4 class="mb-2 mt-2"><span class="text-primary">Sport Center</span> Terbaru</h4>
        <div class="row">
            @foreach ($new_sc as $new)
                @if ($new['price'] != null)
                    <div class="col-6 col-sm-4 col-md-3 col-xl-5col mb-2" style="z-index: 10">
                        <div class="product-default">
                            <figure>
                                <a href="{{ route('sport-center-detail', $new['slug']) }}">
                                    @if (count($new['sc_gallery']) > 0)
                                        <img src="{{ asset('/media/' . $new['sc_gallery'][0]->picture) }}" width="220"
                                            height="220" alt="product" />
                                    @else
                                        <img src="{{ asset('enviro/media/misc/image.png') }}"
                                            style="width: 150px!important; height: auto;" alt="product"
                                            class="mx-auto" />
                                    @endif
                                </a>
                            </figure>

                            <div class="product-details">
                                <h3 class="product-title" style="font-weight: 600; margin-bottom: 10px"> <a
                                        href="{{ route('sport-center-detail', $new['slug']) }}">{{ $new['name'] }}</a>
                                </h3>
                                <span style="padding-bottom: 10px">
                                    @if ($new['city_name'] != null)
                                        <i class="fas fa-map-pin pr-3"></i>{{ $new['city_name'] }}
                                    @endif

                                    @if ($new['avg_rate'] != null)
                                        <i class="fa fa-star pl-2" style="color: gold"></i> {{ $new['avg_rate'] }}
                                    @endif
                                </span>
                                <span style="font-weight: normal; color: black;" class="pb-1"> Harga mulai
                                </span>
                                <span class="text-primary pb-3"
                                    style="font-weight: 600;font-size: larger;">{{ \CustomHelp::idr($new['price']) }}</span>

                                <div class="product-action">
                                    <a href="{{ route('sport-center-detail', $new['slug']) }}"
                                        class="btn-icon btn-add-cart"><i
                                            class="fa fa-arrow-right"></i><span>Detail</span></a>
                                </div>
                            </div><!-- End .product-details -->
                        </div>
                    </div><!-- End .col-sm-4 -->
                @endif
            @endforeach
        </div>
    </section>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>Apakah Anda ingin membuka aplikasi atau mengunduhnya dari Play Store?</p><br>
            <a href="#" id="btn-deeplink" target="_blank" class="btn btn-sm btn-primary btn-border mb-1"
                style="border-radius: 5px;">Buka Aplikasi</a>
            <a href="#" target="_blank" class="btn btn-sm" id="btn-download" style="border-radius: 5px;">Unduh
                Aplikasi</a>

            <input type="hidden" value="{{ isset($common['url_playstore']) ? $common['url_playstore'] : null }}"
                id="playstore">
            <input type="hidden" value="{{ isset($common['url_appstore']) ? $common['url_appstore'] : null }}"
                id="appstore">
            <input type="hidden" value="{{ isset($common['deep_link']) ? $common['deep_link'] : null }}"
                id="deeplink">
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const deviceType = detectDeviceType();
            const device = detectType();
            const url_playstore = $('#playstore').val();
            const url_appstore = $('#appstore').val();
            const url_deep_link = $('#deeplink').val();

            const modal = document.getElementById("myModal");
            const closeBtn = document.querySelector(".close");
            modal.style.display = "none";

            if (deviceType == 'Mobile') {
                modal.style.display = "block";

                $('#btn-deeplink').attr('href', url_deep_link);
                if (device == 'iPhone') {
                    $("#btn-download").attr('href', url_appstore);
                } else if (device == 'Android') {
                    $("#btn-download").attr('href', url_playstore);
                }
            }

            closeBtn.addEventListener("click", function() {
                modal.style.display = "none";
            });
        });

        function detectType() {
            var userAgent = navigator.userAgent;

            if (userAgent.match(/Android/i)) {
                return "Android";
            } else if (userAgent.match(/iPhone|iPad|iPod/i)) {
                return "iPhone";
            } else {
                return "Other";
            }
        }

        function detectDeviceType() {
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                return 'Mobile';
            } else if (/Tablet|iPad/i.test(navigator.userAgent)) {
                return 'Tablet';
            } else {
                return 'Desktop';
            }
        }
    </script>
@endsection
