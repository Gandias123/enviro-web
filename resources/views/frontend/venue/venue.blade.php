@extends('frontend.base_layout')

@push('meta')
    <title>{{ 'Raga Sport - Sport Center' }}</title>

    <meta name="title" content="{{ \CustomHelp::metatag()['meta_title'] }}" />
    <meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
    <meta name="description" content="{{ \CustomHelp::metatag()['meta_description'] }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ \CustomHelp::metatag()['meta_description'] }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="">

    <meta property="twitter:description" content="{{ \CustomHelp::metatag()['meta_description'] }}">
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
    {{-- @dd($common) --}}
    <div class="home-slider slide-animate owl-carousel owl-theme show-nav-hover nav-big mb-2 text-uppercase"
        data-owl-options="{
    'loop': false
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
                        <h4 class="text-transform-none m-b-3">Pesan Ruang Olahraga Ideal untuk Acara Anda Hari Ini!</h4>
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
        {{-- <div class="card-middle">
        <div class="yellow-box">
            <span class="font-weight-medium">Filter</span>
        </div>
    </div> --}}
        <div class="container cta">
            <h5>Filter</h5>
            <div class="search-section cta-border" style="background: #e9e9e9">
                <div class="row search-form appear-animate" data-animation-name="fadeInUpShorter">
                    <div class="col-md-5 col-lg-5">
                        <label for="search">Sarana Olahraga</label>
                        <input type="text" class="form-control mb-0 input-search-custom" name="filter_search_val"
                            id="filter_search_val" placeholder="Masukkan nama venue"
                            value="{{ isset(request()->search) && request()->search != '' ? request()->search : null }}">
                    </div>
                    <div class="col-md-5 col-lg-5">
                        <label for="city">Pilih Kota</label>
                        <div class="select-custom">
                            <select class="form-control mb-0" name="filter_city_id" id="filter_city_id">
                                <option value="">Semua Kota</option>
                                @foreach ($city as $item)
                                    <option value="{{ $item->id }}" @if (isset(request()->city) && request()->city == $item->id) selected @endif>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-lg-2">
                        <label for=""></label>
                        <button id="search_btn"
                            class="btn btn-borders btn-rounded btn-outline-primary ls-25 btn-block btn_search">Cari</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3">
                <label for="city">Urutkan berdasarkan</label>
                <div class="select-custom" style="width: max-content!important;">
                    <select class="form-control form-control-sm mb-0" name="sort" id="sort"
                        style="border-radius: 30px!important; width:150px">
                        <option value="">All</option>
                        <option value="venue_name">Nama Venue</option>
                        <option value="rating">Rating</option>
                        <option value="price">Terjangkau</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($sport_center as $sc)
                @if ($sc['price'] != '')
                    <div class="col-6 col-sm-4 col-md-3 col-xl-5col col-lg-5col mb-2">
                        <div class="product-default">
                            <figure>
                                <a href="{{ route('sport-center-detail', $sc['slug']) }}">
                                    @if (count($sc['gallery']) > 0)
                                        <img src="{{ asset('/media/' . $sc['gallery'][0]->picture) }}" width="220"
                                            height="220" alt="product" />
                                    @else
                                        <img src="{{ asset('enviro/media/misc/image.png') }}"
                                            style="width: 150px!important; height: auto;" alt="product" class="mx-auto" />
                                    @endif
                                </a>
                            </figure>

                            <div class="product-details">
                                <h3 class="product-title" style="font-weight: 600; margin-bottom: 10px"> <a
                                        href="{{ route('sport-center-detail', $sc['slug']) }}">{{ $sc['name'] }}</a>
                                </h3>

                                <div class="row">
                                    <div class="col-md-6 text-left pb-3">
                                        @if (count($sc['booking']) > 0)
                                            <span class="badge badge-pill badge-danger"
                                                style="font-weight: 500!important">Tidak Tersedia</span>
                                        @else
                                            <span class="badge badge-pill badge-success"
                                                style="font-weight: 500!important">Tersedia</span>
                                        @endif
                                    </div>
                                </div>

                                <span style="padding-bottom: 10px">
                                    @if (isset($sc['city_name']))
                                        <i class="fas fa-map-pin pr-3"></i>{{ $sc['city_name'] }}
                                    @endif
                                    @if ($sc['avg_rate'] != '')
                                        <i class="fa fa-star pl-2" style="color: gold"></i> {{ $sc['avg_rate'] }}
                                    @endif
                                </span>

                                <span style="font-weight: normal; color: black;" class="pb-1"> Harga mulai
                                </span>
                                <span class="text-primary pb-3"
                                    style="font-weight: 600;font-size: larger;">{{ \CustomHelp::idr($sc['price']) }}</span>

                                <div class="product-action">
                                    <a href="{{ route('sport-center-detail', $sc['slug']) }}"
                                        class="btn-icon btn-add-cart btn-primary"><i
                                            class="fa fa-arrow-right"></i><span>Detail</span></a>
                                </div>
                            </div><!-- End .product-details -->
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <nav class="toolbox toolbox-pagination justify-content-center">
            <ul class="pagination toolbox-item">
                {!! $sport_center->links() !!}
            </ul>
        </nav>
    </section>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js">
    </script>
    <script>
        function showLoading(show) {
            // body...
            if (show == true) {
                $.LoadingOverlay("show");
                setTimeout(function() {
                    $.LoadingOverlay("hide");
                }, 5000);

            } else {
                $.LoadingOverlay("hide");
            }
        }

        // filter search
        $('.btn_search').on('click', function() {
            var data = {
                'search': $('#filter_search_val').val(),
                'city': $('#filter_city_id').val()
            }

            if (data['city'] == '' && data['search'] == '') {
                var url = "{{ url('sport-center/') }}";
            } else {
                var url = "{{ url('sport-center/') }}" + '?search=' + data['search'] + '&city=' + data['city'];
            }

            $.ajax({
                url: url,
                data: data,
                type: 'GET',
                enctype: "multipart/form-data",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    window.location.href = url;
                }
            });
        });

        // filter sort
        $('#sort').change(function() {
            const sort = $(this).val();

            var data = $(this).serialize();
            var url = "{{ url()->full() }}";
            var decodedUrl = url.replace(/&amp;/g, '&');

            // Buat objek URL dari string URL
            var url = new URL(decodedUrl);
            // Cek apakah ada parameter "search" dalam URL
            var hasSearchParam = url.searchParams.has("search");

            var final_url = decodedUrl;
            if (hasSearchParam == true) {
                final_url = final_url + '&sort=' + sort;
            } else {
                final_url = "{{ url('sport-center') }}" + '?sort=' + sort;
            }
            showLoading(true);
            $.ajax({
                url: decodedUrl,
                data: data,
                type: 'GET',
                enctype: "multipart/form-data",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    window.location.href = final_url;
                }
            });
        });
    </script>
@endsection
