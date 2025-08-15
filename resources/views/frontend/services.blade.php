@extends('frontend.base_layout')

@push('meta')
    <title>{{ isset($title) ? 'Raga Sport - ' . $title : 'Raga Sport - Home' }}</title>

    <meta name="title" content="{{ \CustomHelp::metatag()['meta_title'] }}" />
    <meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="{{ isset($image) ? asset('/media/') . '/' . $image : null }}">

    <meta property="twitter:description" content="{{ $description }}">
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
    <div class="container">
        <div class="mb-3 mt-4">
            <h2 class="title title-underline divider">{{ $title }}</h2>
        </div>
        <div class="row">
            <div class="col-12 col-lg-12 col-md-12 main-content product-sidebar-right">
                @if (isset($image))
                    <div class="product-images1">
                        <div class="main-image1">
                            <img src="{{ asset('/media/' . $image) }}" alt="Main Image">
                        </div>
                    </div>
                @else
                    <div class="product-images1">
                        <div class="main-image1">
                            <img src="{{ asset('enviro/media/misc/mini2.jpg') }}" alt="Main Image">
                        </div>
                    </div>
                @endif
                <div class="row mb-3 mt-2">
                    <div class="col-12 col-lg-12 col-md-12">
                        <h5 class="title" style="font-size: 12pt">Detail {{ $title }}</h5>
                        <div class="content-service" style="line-height: 24px;text-align: justify;">
                            {!! $content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="row mt-4 mb-3">
        <div class="team-section container">
            <h4 class="title-decorate text-center text-dark d-flex align-items-center">Apa Kata <span class="text-primary pl-2 pr-2">Mereka</span> ?</h4>
        </div>

        <div class="container mt-4">
            <div class="testimonials-carousel owl-carousel owl-theme images-left" data-owl-options="{
                'margin': 20,
                'lazyLoad': true,
                'autoHeight': true,
                'dots': false,
                'responsive': {
                    '0': {
                        'items': 1
                    },
                    '992': {
                        'items': 2
                    }
                }
            }">

                <div class="testimonial">
                    <div class="testimonial-owner">
                        <figure>
                            <img src="{{asset('frontend/assets/images/clients/client1.png')}}" alt="client">
                        </figure>

                        <div>
                            <strong class="testimonial-title">Jhon</strong>
                        </div>
                    </div>

                    <blockquote>
                        <p>Kami memahami bahwa setiap proyek pembangunan GOR memiliki kebutuhan dan tujuan yang berbeda. Tim ahli kami akan bekerja sama dengan klien untuk memahami visi dan persyaratan khusus mereka. </p>
                    </blockquote>
                </div>
            </div><!-- End .testimonials-slider -->
        </div>
    </div> --}}

        <div class="row mt-4 mb-4">
            <div class="container cta">
                <div class="cta-simple cta-border cta-bg red">
                    <h3>Try It Now!</h3>
                    <p>Download for free and join now. Enable Pro features from the app to get tips</p>
                    <div class="pt-3">
                        <a href="#">
                            <img src="{{ asset('frontend/assets/images/logos/logo-appstore.png') }}" width="100px"
                                height="auto" style="display: inline" alt="" srcset="">
                        </a>
                        <a href="#">
                            <img src="{{ asset('frontend/assets/images/logos/logo-playstore.png') }}" width="100px"
                                height="auto" style="display: inline" alt="" srcset="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
