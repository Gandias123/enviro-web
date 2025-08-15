@extends('frontend.base_layout')

@push('meta')
    <title>{{ 'Raga Sport - Not Found' }}</title>

    <meta name="title" content="" />
    <meta name="keywords" content="" />
    <meta name="description" content="">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="">

    <meta property="twitter:description" content="">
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

@section('content')
    <section class="container">
        <div class="mb-3 mt-4">
            <div class="row">

                <div class="col-md-12 text-center">
                    <h2 class="contact-title font2 mt-2 mb-2"><strong>Oops!</strong></h2>
                    <p>Halaman tidak ditemukan.</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6 text-center" style="margin: 0 auto">
                    <img src="{{ asset('/enviro/media/illustrations/dozzy-1/18-dark.png') }}" alt="">
                </div>
            </div>
        </div>
    </section>
@endsection
