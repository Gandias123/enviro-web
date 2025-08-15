@extends('frontend.base_layout')

@push('meta')
<title>{{ 'Raga Sport - FaQ' }}</title>

<meta name="title" content="{{ \CustomHelp::metatag()['meta_title'] }}" />
<meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
<meta name="description" content="{{ $common['description'] }}">
<meta name="author" content="">

<!--Meta data-->
<meta property="og:description" content="{{ $common['description'] }}">
<meta property="og:url" content="{{ request()->path() }}">
<meta property="og:image" itemprop="image" content="{{ isset($image) ? asset('/media/') . '/' .$image : null }}">

<meta property="twitter:description" content="{{ $common['description'] }}">
<meta property="twitter:url" content="{{ request()->path() }}">
<meta property="twitter:image" content="{{ isset($image) ? asset('/media/') . '/' .$image : null }}">
<!-- End meta data -->

<script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window,document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{\CustomHelp::metatag()['fb_pixel_id']}}');
    fbq('track', 'PageView');
</script>

@endpush

@section('content')
<div class="home-slider slide-animate owl-carousel owl-theme show-nav-hover nav-big mb-2 text-uppercase" data-owl-options="{
    'loop': false
}">
    <div class="home-slide home-slide1 banner" style="height: 300px!important">
        <img class="slide-bg" src="{{asset('/media/') . "/" . $banner}}" width="1903" height="499" alt="slider image" style="height: inherit!important">
        <div class="overlay-slider"></div>
        <div class="container d-flex align-items-center text-center">
            <div class="banner-layer appear-animate" data-animation-name="fadeInUpShorter" style="left: 0px!important; right: 0px!important;">
                <h1 class="mb-3 text-white" style="font-weight: 600">Frequently Asked Questions</h1>
            </div>
            <!-- End .banner-layer -->
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-12 col-lg-12 col-md-12 main-content">
            <!--loop here-->
            {{-- @if (isset($result))
                @foreach ($result as $key=>$item)
                    <div class="mt-2" id="accordion2">

                        <div class="card card-accordion accordion-boxed">
                            <a class="card-header" href="#" data-toggle="collapse" data-target="#collapse{{$key}}"
                                aria-expanded="true" aria-controls="collapse{{$key}}">
                                {{ $item['question'] }}
                            </a>

                            <div id="collapse{{$key}}" class="collapse" data-parent="#accordion2">
                                <p>{{ $item['answer'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif --}}
            <div style="line-height: 2.1;">
                {!! $result->value !!}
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
                <p>Download for free and join now. Enable Pro  features from the app to get tips</p>
                <div class="pt-3">
                    <a href="#">
                        <img src="{{asset('frontend/assets/images/logos/logo-appstore.png')}}" width="100px" height="auto" style="display: inline" alt="" srcset="">
                    </a>
                    <a href="#">
                        <img src="{{asset('frontend/assets/images/logos/logo-playstore.png')}}" width="100px" height="auto" style="display: inline" alt="" srcset="">
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
