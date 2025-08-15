<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>

<body>

    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Document Wrapper
=============================== -->
    <div class="font-custom" id="main-wrapper">

        <!-- Header
  ============================ -->
        <header id="header" class="sticky-top">
            <!-- Navbar -->
            <nav class="primary-menu navbar navbar-expand-lg bg-dark navbar-text-light navbar-dropdown-dark border-0">
                <div class="container-fluid">
                    <!-- Sidebar Toggler -->
                    <button id="sidebarCollapse" class="navbar-toggler d-block d-md-none"
                        type="button"><span></span><span class="w-75"></span><span class="w-50"></span></button>

                    <!-- Logo -->
                    @yield('logo')
                    <!-- <span class="text-2 text-light ml-2">v1.0</span>  -->
                    <!-- Logo End -->

                    <!-- Navbar Toggler -->
                    <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse"
                        data-target="#header-nav"><span></span><span></span><span></span></button>

                    <div id="header-nav" class="collapse navbar-collapse justify-content-end">
                        <a href="{{ isset($common) ? $common['url_playstore'] : '#' }}" target="_blank">
                            <img width="120" height="40"
                                src="{{ asset('frontend/assets/images/logos/logo-playstore.png') }}">
                        </a>
                        <a data-toggle="tooltip" href="{{ isset($common) ? $common['url_appstore'] : '#' }}"
                            target="_blank">
                            <img width="120" height="40"
                                src="{{ asset('frontend/assets/images/logos/logo-appstore.png') }}">
                        </a>
                    </div>
                </div>
            </nav>
        </header>
        <!-- Header End -->

        <!-- Content
  ============================ -->
        <div id="content" role="main" class="mt-5">

            <div class="content">
                <div class="container">
                    @yield('content')
                </div>
            </div>
        </div>


    </div>


    <!-- JavaScript ============================ -->
    @yield('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
