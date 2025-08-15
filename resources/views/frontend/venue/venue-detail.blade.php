@extends('frontend.base_layout')

@push('meta')
    <title>{{ isset($detail) ? 'Raga Sport - ' . $detail->name : 'Raga Sport - Sport Center' }}</title>

    <meta name="title" content="{{ isset($detail) ? 'Raga Sport - ' . $detail->name : 'Raga Sport - Sport Center' }}" />
    <meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
    <meta name="description" content="{{ isset($detail) ? $detail->description : null }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ isset($detail) ? $detail->description : null }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image"
        content="{{ count($venue_gallery) > 0 ? asset('/media/') . '/' . $venue_gallery[0]->picture : null }}">

    <meta property="twitter:description" content="{{ isset($detail) ? $detail->description : null }}">
    <meta property="twitter:url" content="{{ request()->path() }}">
    <meta property="twitter:image"
        content="{{ count($venue_gallery) > 0 ? asset('/media/') . '/' . $venue_gallery[0]->picture : null }}">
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
            <h2 class="title title-underline divider">{{ $detail->name }}</h2>
        </div>
        <div class="row">
            <div class="col-lg-9 main-content product-sidebar-right">
                <div class="product-single-container product-single-default">

                    <div class="row">
                        <div class="col-md-12 product-single-image">
                            <div class="product-slider-container">
                                <div class="product-single-carousel owl-carousel owl-theme show-nav-hover">
                                    {{-- loop here --}}
                                    @foreach ($sc_gallery as $gallery)
                                        <div class="product-item">
                                            <img class="product-single-image"
                                                src="{{ asset('/media/' . $gallery->picture) }}"
                                                data-zoom-image="{{ asset('/media/' . $gallery->picture) }}" width="468"
                                                height="468" alt="product" />
                                        </div>
                                    @endforeach
                                </div>
                                <!-- End .product-single-carousel -->
                                <span class="prod-full-screen">
                                    <i class="icon-plus"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-9 product-single-gallery">
                            <div class="prod-thumbnail owl-dots">
                                {{-- loop here --}}
                                @foreach ($sc_gallery as $gallery)
                                    <div class="owl-dot">
                                        <img src="{{ asset('/media/' . $gallery->picture) }}" width="110" height="110"
                                            style="height: 100px!important; object-fit: cover; border-radius:10px; border: 1px solid #21293c"
                                            alt="product-thumbnail" />
                                    </div>
                                @endforeach
                            </div>
                        </div><!-- End .product-single-gallery -->
                    </div><!-- End .row -->
                </div><!-- End .product-single-container -->

                <div class="product-single-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="product-tab-desc" data-toggle="tab" href="#product-desc-content"
                                role="tab" aria-controls="product-desc-content" aria-selected="true">Detail</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="product-desc-content" role="tabpanel"
                            aria-labelledby="product-tab-desc">
                            <div class="product-desc-content">
                                <b>Lokasi</b>
                                <div class="row">
                                    <div class="col">
                                        Alamat: {{ $detail->address }}
                                        {{-- {{$detail->city_name . ', ' . $detail->province_name}} --}}
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6 pr-5">
                                        <b>Deskripsi</b><br>
                                        <p>{!! $detail->description !!}</p>
                                    </div>
                                    <div class="col-md-6 pl-5">
                                        <b>Fasilitas</b><br>
                                        @foreach ($facility as $facility)
                                            <div class="row">
                                                <div class="col">
                                                    <img src="{{ asset('/media/') . '/' . $facility->thumbnail }}"
                                                        alt="Enviro"
                                                        style="width: 35px;display: inline;margin-right: 10px">
                                                    {{ $facility->facility }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div><!-- End .product-desc-content -->
                        </div><!-- End .tab-pane -->
                    </div><!-- End .tab-content -->
                </div><!-- End .product-single-tabs -->

                <!-- Galeri sc -->
                @if (count($venue_gallery) > 0)
                    <h4>Galeri Venue</h4>

                    <div class="row mb-3 mt-2">
                        <div class="col-md-12">
                            <div class="product-images1">
                                <div class="col-md-12">
                                    <div class="main-image1">
                                        <img src="{{ asset('/media/' . $venue_gallery[0]->picture) }}" alt="Main Image">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="thumbnail-container1">
                                        <div class="thumbnail-images1">
                                            @foreach ($venue_gallery as $item)
                                                <div class="thumbnail-item1">
                                                    <img src="{{ asset('/media/' . $item->picture) }}" alt="Thumbnail 1">
                                                    <div class="title-gallery">
                                                        {{ $item->name }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- detail jadwal -->
                <h4>Info Pemesanan</h4>
                <div class="cta">
                    <div class="booking-info cta-border">
                        <div class="form-group form-group-sm row">
                            <label for="date" class="col-sm-4 col-form-label">Pilih Venue</label>
                            <div class="col-sm-5">
                                <div class="select-custom">
                                    <select class="form-control form-control-sm" name="venue_id" id="venue_id">
                                        @foreach ($venue_list as $key => $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group form-group-sm row">
                            <label for="date" class="col-sm-4 col-form-label">Tanggal Booking</label>
                            <div class="col-sm-5">
                                <input type="date" name="date_booking" id="date_booking"
                                    class="form-control form-control-sm" min="<?= date('Y-m-d') ?>"
                                    value="{{ isset($selectedDate) ? date('Y-m-d', strtotime($selectedDate)) : date('Y-m-d') }}">
                            </div>
                        </div>
                        <!-- list date -->
                        <div class="form-group row date-scroll">
                            @php
                                $next_date = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                            @endphp

                            @foreach ($dates as $key => $date)
                                @php
                                    $check_time = date('H:i') > '20:00';
                                    $class = 'days cards';

                                    if (!$check_time) {
                                        if ($date['date'] == date('Y-m-d')) {
                                            $class .= ' selected';
                                            $id = 'selected_onload';
                                        }
                                    } else {
                                        if ($date['date'] == $next_date) {
                                            $class .= ' selected';
                                            $id = 'selected_onload';
                                        }
                                    }
                                @endphp

                                <div class="{{ $class }}" {{ isset($id) ? 'id=' . $id : '' }}
                                    onclick="toggleSelection({{ $key + 1 }}, {{ $date['weekday'] }}, '{{ $date['date'] }}')">
                                    <label class="day_field">
                                        {{ $date['day'] }}
                                        <br><span>{{ $date['formatted_date'] }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-group row" id="schedule-container">
                        </div>
                        <div class="alert alert-info"
                            style="background-color: #F15300;color: #fff;border-radius: 10px;padding: 20px;">
                            <div class="alert-wrapper">
                                <h4 style="color: #fff">Install Enviro untuk melakukan booking</h4>
                                <p>Dapatkan kemudahan booking tempat olahraga favoritmu. Sekarang, olahraga lebih mudah dan
                                    cepat!</p>
                                <a href="{{ $common['url_appstore'] }}">
                                    <img src="{{ asset('frontend/assets/images/logos/logo-appstore.png') }}"
                                        width="150px" height="auto" style="display: inline" alt=""
                                        srcset="">
                                </a>
                                <a href="{{ $common['url_playstore'] }}">
                                    <img src="{{ asset('frontend/assets/images/logos/logo-playstore.png') }}"
                                        width="150px" height="auto" style="display: inline" alt=""
                                        srcset="">
                                </a>

                            </div>
                        </div>
                        <!-- end list date -->
                    </div>
                </div>
                <!-- end detail jadwal -->

            </div><!-- End .col-lg-9 -->

            <div class="sidebar-overlay"></div>
            <div class="sidebar-toggle custom-sidebar-toggle"><i class="fas fa-sliders-h"></i></div>
            <aside class="sidebar-product col-lg-3 mobile-sidebar">
                <div class="sidebar-wrapper">
                    <div class="widget widget-featured">
                        <h3 class="widget-title">Sport Center Serupa</h3>

                        <div class="widget-body">
                            <div class="owl-carousel widget-featured-products">
                                <div class="featured-col">
                                    @foreach ($related_venue as $item)
                                        <div class="product-default left-details product-widget"
                                            style="margin-bottom: 1.9rem; padding: 10px;">
                                            <div style="max-width: 100px">
                                                @if (isset($item['gallery']))
                                                    <a href="{{ route('sport-center-detail', $item['slug']) }}">
                                                        <img src="{{ asset('/media/' . $item['gallery']->picture) }}"
                                                            width="75" height="75" alt="product-widget"
                                                            style="height: 75px!important;" />
                                                    </a>
                                                @else
                                                    <img src="{{ asset('enviro/media/misc/image.png') }}"
                                                        style="width: 75px!important; height: auto;"
                                                        alt="product-widget" />
                                                @endif
                                            </div>
                                            <div class="product-details related">
                                                <h3 class="product-title"> <a
                                                        href="{{ route('sport-center-detail', $item['slug']) }}">{{ $item['name'] }}</a>
                                                </h3>

                                                <span style="font-size: 1.3rem">Harga mulai dari</span>
                                                <div class="price-box">
                                                    <span
                                                        class="product-price">{{ \CustomHelp::idr($item['price']) }}</span>
                                                </div><!-- End .price-box -->
                                            </div><!-- End .product-details -->
                                        </div>
                                    @endforeach
                                </div><!-- End .featured-col -->
                            </div><!-- End .widget-featured-slider -->
                        </div><!-- End .widget-body -->
                    </div><!-- End .widget -->
                </div>
            </aside><!-- End .col-md-3 -->
        </div><!-- End .row -->
    </section>


    @include('frontend.venue.js')

@endsection
