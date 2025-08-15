@extends('frontend.base_layout')

@push('meta')
    <title>{{ 'Raga Sport - Hubungi Kami' }}</title>

    <meta name="title" content="{{ \CustomHelp::metatag()['meta_title'] }}" />
    <meta name="keywords" content="{{ \CustomHelp::metatag()['meta_keyword'] }}" />
    <meta name="description" content="{{ $common['description'] }}">
    <meta name="author" content="">

    <!--Meta data-->
    <meta property="og:description" content="{{ $common['description'] }}">
    <meta property="og:url" content="{{ request()->path() }}">
    <meta property="og:image" itemprop="image" content="{{ isset($image) ? asset('/media/') . '/' . $image : null }}">

    <meta property="twitter:description" content="{{ $common['description'] }}">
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
    <section class="container">
        <div class="mb-3 mt-4">
            <div class="row">

                <div class="col-md-12 text-center">
                    <span>Hubungi Kami</span>
                    <h2 class="contact-title font2 mt-2 mb-2"><strong>Kami selalu siap membantu Anda</strong></h2>
                    <p>Apabila Anda membutuhkan informasi lebih lanjut, silahkan menghubungi kami melalui kontak yang
                        disediakan sesuai kebutuhan.</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card text-center" style="border-radius: 5px;">
                        <div class="card-body">
                            <span class="fas fa-comments" style="font-size: 32px; color: #f26100"></span>
                            <h5 class="card-title h3">Live Chat</h5>
                            <p class="card-text">Sampaikan pertanyaan anda melalui live chat whatsapp. Tim kami akan
                                menghubungi anda secepatnya</p>
                            <a href="https://wa.me/{{ isset($common) ? strip_tags($common['phone']) : null }}"
                                class="btn btn-primary mt-2" style="text-decoration: none; border-radius: 5px">
                                <i class="fas fa-comments" style="font-size: 22px"></i> Chat via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-center" style="border-radius: 5px;">
                        <div class="card-body">
                            <span class="fas fa-phone" style="font-size: 32px; color: #f26100"></span>
                            <h5 class="card-title h3">Call Center</h5>
                            <p class="card-text">Anda dapat menghubungi call center kami pada jam kerja.</p>
                            <p>Office hours: 09:00 - 17:00 WIB</p>
                            <a href="tel:{{ isset($common) ? strip_tags($common['phone']) : null }}"
                                class="btn btn-primary mt-2" style="text-decoration: none; border-radius: 5px">
                                <i class="fas fa-phone" style="font-size: 22px"></i> {!! isset($common) ? strip_tags($common['phone']) : null !!}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12 text-center">
                    <h3 class="mb-2">Lokasi kantor pusat Enviro</h3>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2815866702063!2d112.75613047396904!3d-7.322234372003305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb81bb0df4e3%3A0x841eab823633af45!2sXeno%20Persada%20Teknologi!5e0!3m2!1sid!2sid!4v1690428918813!5m2!1sid!2sid"
                        width="100%" height="450" style="border:0; border-radius: 7px" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
