<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

{{-- <title>{{ isset($common['title']) ? $common['title'] : 'Raga Sport' }}</title> --}}

@stack('meta')

<!-- Favicon -->
<link rel="icon" type="image/x-icon"
    href="{{ isset(\CustomHelp::metatag()['common']['favicon']) ? asset('/media/' . \CustomHelp::metatag()['common']['favicon']) : asset('enviro/media/logos/favicon.png') }}">
<link rel="preload" href="{{ asset('frontend/assets/vendor/fontawesome-free/webfonts/fa-regular-400.woff2') }}"
    as="font" type="font/woff2" crossorigin="anonymous">
<link rel="preload" href="{{ asset('frontend/assets/vendor/fontawesome-free/webfonts/fa-solid-900.woff2') }}"
    as="font" type="font/woff2" crossorigin="anonymous">
<link rel="preload" href="{{ asset('frontend/assets/vendor/fontawesome-free/webfonts/fa-brands-400.woff2') }}"
    as="font" type="font/woff2" crossorigin="anonymous">

<script>
    WebFontConfig = {
        google: {
            families: ['Open+Sans:400,600', 'Poppins:400,500,600,700']
        }
    };
    (function(d) {
        var wf = d.createElement('script'),
            s = d.scripts[0];
        wf.src = '{{ asset('frontend/assets/js/webfont.js') }}';
        wf.async = true;
        s.parentNode.insertBefore(wf, s);
    })(document);
</script>

<!-- Plugins CSS File -->
<link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css?v1.2') }}">

<!-- Main CSS File -->
{{-- <link rel="stylesheet" href="{{asset('frontend/assets/css/style.min.css')}}"> --}}
<link rel="stylesheet" href="{{ asset('frontend/assets/css/demo42.min.css?v1.2') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/custom.css?v1.2') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('frontend/assets/vendor/fontawesome-free/css/all.min.css?v1.2') }}">

<style>
    .swal2-popup {
        font-size: 1.6rem !important;
    }
</style>

@stack('css')
