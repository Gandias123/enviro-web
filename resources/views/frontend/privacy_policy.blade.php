@extends('frontend.base_layout')

@push('meta')
<title>{{ 'Raga Sport - Syarat Ketentuan' }}</title>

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

@push('css')
<style>
    a{
        color: #000;
    }
    .show-active{
        font-weight: 600;
        text-decoration: none;
    }
</style>

@endpush

@section('content')
<div class="container">
    <div class="row mt-3">
        <div class="col-lg-3 col-md-12 main-content">
            <div class="card shadow-md p-3 mb-5 bg-body rounded">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item"><a href="#" id="tos">Syarat & Ketentuan</a></li>
                  <li class="list-group-item"><a href="#" id="privacy">Kebijakan Privasi</a></li>
                </ul>
              </div>
        </div>
        <div class="col-lg-8 col-md-12 main-content mb-3">
            <div id="privacy_policy" style="line-height: 2.2">
                {!! isset($privacy_policy) ? $privacy_policy->value : 'Tidak ada data' !!}
            </div>
            <div id="term_condition" style="line-height: 2.2">
                {!! isset($tos) ? $tos->value : 'Tidak ada data' !!}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#privacy_policy').hide();
        $('#term_condition').hide();

        const tos = document.getElementById("tos");
        const privacy = document.getElementById("privacy");

        var lastPathSegment = window.location.pathname.split('/').pop();

        if (lastPathSegment === "privacy-policy") {
            $('#privacy_policy').show();
            privacy.classList.add("show-active");
        }else{
            $('#term_condition').show();
            tos.classList.add("show-active");
        }
    });

    $('#tos').on('click', function () {
        const tos = document.getElementById("tos");
        const privacy = document.getElementById("privacy");

        hide_section();

        $('#term_condition').show();
        privacy.classList.remove("show-active");
        tos.classList.add("show-active");
    });

    $('#privacy').on('click', function () {
        const tos = document.getElementById("tos");
        const privacy = document.getElementById("privacy");

        hide_section();

        $('#privacy_policy').show();
        privacy.classList.add("show-active");
        tos.classList.remove("show-active");
    });

    function hide_section() {
        $('#privacy_policy').hide();
        $('#term_condition').hide();
    }
</script>
@endsection
