<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {!! theme()->printHtmlAttributes('html') !!}
    {{ theme()->printHtmlClasses('html') }}>
{{-- begin::Head --}}

<head>
    <meta charset="utf-8" />
    @php
        $breadcrumb = bootstrap()->getBreadcrumb() ?? [];
    @endphp
    @if (count(request()->all()) > 0)
        @php
            $title = theme()->getOption('page', 'title');
        @endphp
        @if (!empty($breadcrumb))
            @foreach ($breadcrumb as $item)
                <!--begin::Item-->
                @if ($item['active'] === true)
                    @php
                        $title = $item['title'];
                    @endphp
                @endif
            @endforeach
        @endif
    @else
        @php
            $title = theme()->getOption('page', 'title');
        @endphp
    @endif

    <title>Enviro - {{ $title }} {{ ucfirst(theme()->getOption('meta', 'title')) }}</title>
    <meta name="description" content="#" />
    <meta name="keywords" content="#" />

    {{-- <meta name="description" content="{{ ucfirst(theme()->getOption('meta', 'description')) }}"/>
    <meta name="keywords" content="{{ theme()->getOption('meta', 'keywords') }}"/>
     --}}
    <link rel="canonical" href="{{ ucfirst(theme()->getOption('meta', 'canonical')) }}" />
    <link rel="icon" href="{{ asset(theme()->getDemo() . '/' . theme()->getOption('assets', 'favicon')) }}" />
    <link rel="shortcut icon" href="{{ asset(theme()->getDemo() . '/' . theme()->getOption('assets', 'favicon')) }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // dd(ucfirst(theme()->getOption('meta', 'description')));
    @endphp

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <meta name="robots" content="noindex,nofollow">

    @include('base.partials.css')


    {{-- begin::Fonts --}}
    {{ theme()->includeFonts() }}
    {{-- end::Fonts --}}

    @if (theme()->hasOption('page', 'assets/vendors/css'))
        {{-- begin::Page Vendor Stylesheets(used by this page) --}}
        @foreach (array_unique(theme()->getOption('page', 'assets/vendors/css')) as $file)
            {!! preloadCss(assetCustom($file)) !!}
        @endforeach
        {{-- end::Page Vendor Stylesheets --}}
    @endif

    @if (theme()->hasOption('page', 'assets/custom/css'))
        {{-- begin::Page Custom Stylesheets(used by this page) --}}
        @foreach (array_unique(theme()->getOption('page', 'assets/custom/css')) as $file)
            {!! preloadCss(assetCustom($file)) !!}
        @endforeach
        {{-- end::Page Custom Stylesheets --}}
    @endif

    @if (theme()->hasOption('assets', 'css'))
        {{-- begin::Global Stylesheets Bundle(used by all pages) --}}
        @foreach (array_unique(theme()->getOption('assets', 'css')) as $file)
            @if (strpos($file, 'plugins') !== false)
                {!! preloadCss(assetCustom($file)) !!}
            @else
                <link href="{{ assetCustom($file) }}" rel="stylesheet" type="text/css" />
            @endif
        @endforeach
        {{-- end::Global Stylesheets Bundle --}}
    @endif

    @if (theme()->getViewMode() === 'preview')
        {{ theme()->getView('partials/trackers/_ga-general') }}
        {{ theme()->getView('partials/trackers/_ga-tag-manager-for-head') }}
    @endif

    @yield('styles')
</head>
{{-- end::Head --}}

{{-- begin::Body --}}

<body {!! theme()->printHtmlAttributes('body') !!} {!! theme()->printHtmlClasses('body') !!} {!! theme()->printCssVariables('body') !!}>

    @if (theme()->getOption('layout', 'loader/display') === true)
        {{ theme()->getView('layout/_loader') }}
    @endif

    @yield('content')

    {{-- begin::Javascript --}}
    @if (theme()->hasOption('assets', 'js'))
        {{-- begin::Global Javascript Bundle(used by all pages) --}}
        @foreach (array_unique(theme()->getOption('assets', 'js')) as $file)
            <script src="{{ asset(theme()->getDemo() . '/' . $file) }}"></script>
        @endforeach
        {{-- end::Global Javascript Bundle --}}
    @endif

    @if (theme()->hasOption('page', 'assets/vendors/js'))
        {{-- begin::Page Vendors Javascript(used by this page) --}}
        @foreach (array_unique(theme()->getOption('page', 'assets/vendors/js')) as $file)
            <script src="{{ asset(theme()->getDemo() . '/' . $file) }}"></script>
        @endforeach
        {{-- end::Page Vendors Javascript --}}
    @endif

    @if (theme()->hasOption('page', 'assets/custom/js'))
        {{-- begin::Page Custom Javascript(used by this page) --}}
        @foreach (array_unique(theme()->getOption('page', 'assets/custom/js')) as $file)
            <script src="{{ asset(theme()->getDemo() . '/' . $file) }}"></script>
        @endforeach
        {{-- end::Page Custom Javascript --}}
    @endif
    {{-- end::Javascript --}}

    @if (theme()->getViewMode() === 'preview')
        {{ theme()->getView('partials/trackers/_ga-tag-manager-for-body') }}
    @endif

    @include('base.partials.script')
    @yield('scripts')

    <script src="{{ asset('enviro/slim-select-master/dist/slimselect.min.js') }}"></script>
    <script src="{{ asset('enviro/plugins/custom/flatpickr/flatpickr.bundle.js') }}"></script>
    @stack('third_party_scripts')

    <!-- push notification -->

    <script src="https://www.gstatic.com/firebasejs/9.14.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.14.0/firebase-messaging-compat.js"></script>

    <script>
        // For Firebase JS SDK v7.20.0 and later, measurementId is optional
        const firebaseConfig = {
            apiKey: "{{ env('FIREBASE_API_KEY') }}",
            authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
            projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
            storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
            messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
            appId: "{{ env('FIREBASE_APP_ID') }}",
            measurementId: "{{ env('FIREBASE_MEASUREMENT_ID') }}"
        };
        const app = firebase.initializeApp(firebaseConfig)
        const messaging = firebase.messaging()

        var path_worker = '';
        @if (env('APP_ENV') == 'local')
            path_worker = '/website-enviro/public/firebase-messaging-sw.js';
        @elseif (env('APP_ENV') == 'development')
            path_worker = '/firebase-messaging-sw.js';
        @elseif (env('APP_ENV') == 'production')
            path_worker = '/firebase-messaging-sw.js';
        @endif

        navigator.serviceWorker.register(path_worker)
            .then(function(registration) {

                // Request permission and get token.....
                messaging.getToken({
                    serviceWorkerRegistration: registration,
                    vapidKey: "{{ env('FIREBASE_VAPID_KEY') }}"
                }).then((currentToken) => {
                    sendTokenToServer(currentToken)
                }).catch((err) => {
                    console.log(err);
                    // if error
                    setTokenSentToServer(false)
                })
            });

        messaging.onMessage((payload) => {
            toast(payload.data);

            // update list menu
            const menuArr = JSON.parse(payload.data.menu);
            getDataNotification(menuArr)
        })

        function sendTokenToServer(currentToken) {
            if (!isTokenSentToServer()) {
                console.log('Sending token to server ...');
                setTokenSentToServer(true)
            } else {
                console.log('Token already available in the server');
            }
            $('#webTokenFCM').val(currentToken);
        }

        function isTokenSentToServer() {
            return window.localStorage.getItem('sentToServer') === '1'
        }

        function setTokenSentToServer(sent) {
            window.localStorage.setItem('sentToServer', sent ? '1' : '0')
        }

        function toast(payload) {
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toastr-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "50",
                "hideDuration": "100",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            toastr.success(payload.body, "Notifikasi");
        }
    </script>
    <!-- end push notification -->

</body>
{{-- end::Body --}}

</html>
