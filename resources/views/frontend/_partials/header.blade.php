<header class="header">
    <div class="header-middle sticky-header d-lg-none" data-sticky-options="{'mobile': true}">
        <div class="container">
            <div class="header-middle col-lg-2 w-auto pl-0" style="display: contents;">
                <button class="mobile-menu-toggler text-dark mr-2" type="button">
                    <i class="fas fa-bars"></i>
                </button>
                <a href="{{ url('home') }}" class="logo" style="max-width: 175px; margin:0 auto;">
                    @if (\CustomHelp::metatag()['logo'] != '')
                        <img src="{{ asset('/media/' . '/' . \CustomHelp::metatag()['logo']) }}" class="w-100"
                            width="202" height="80" alt="Porto Logo">
                    @else
                        <h4>Enviro</h4>
                    @endif
                </a>
            </div><!-- End .header-left -->
        </div><!-- End .container -->
    </div><!-- End .header-middle -->

    <div class="header-bottom sticky-header d-none d-lg-flex" data-sticky-options="{'mobile': false}">
        <div class="container">
            <nav class="main-nav w-100">
                <ul class="menu w-100">
                    <li>
                        <a href="{{ url('home') }}" style="width: 200px;">
                            @if (\CustomHelp::metatag()['logo'] != '')
                                <img src="{{ asset('/media/' . '/' . \CustomHelp::metatag()['logo']) }}" class="w-100"
                                    width="202" height="80" alt="Porto Logo">
                            @else
                                <h4>Enviro</h4>
                            @endif
                        </a>
                    </li>
                    <li class="{{ request()->is('home') ? 'active' : '' }}">
                        <a href="{{ url('home') }}">Beranda</a>
                    </li>
                    <li class="{{ request()->is('sport-center') ? 'active' : '' }}">
                        <a href="{{ url('sport-center') }}">Sport Center</a>
                    </li>
                    <li class="{{ request()->is('services/1') ? 'active' : '' }}">
                        <a href="#">Jasa & Layanan</a>

                        @php
                            $service = DB::table('settings')->where('key', 'services')->get();
                        @endphp

                        <ul>
                            @foreach ($service as $item)
                                @php
                                    $unserialize = unserialize($item->value);
                                @endphp
                                <li><a href="{{ url('services/' . $item->id) }}">{{ $unserialize['title'] }}</a></li>
                            @endforeach
                        </ul>

                    </li>
                    <li class="{{ request()->is('about') ? 'active' : '' }}">
                        <a href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    {{-- <li class="{{ request()->is('faq') ? 'active' : '' }}">
                        <a href="{{ route('faq') }}">FAQ</a>
                    </li> --}}
                    <li class="{{ request()->is('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}">Hubungi Kami</a>
                    </li>
                    <li class="{{ request()->is('login') ? 'active' : '' }}">
                        <a href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="float-right">
                        <a href="#" class="btn btn-primary text-white">Download Apps</a>
                    </li>
                </ul>
            </nav>
        </div><!-- End .container -->
    </div><!-- End .header-bottom -->
</header><!-- End .header -->
