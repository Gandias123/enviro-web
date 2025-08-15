<footer class="footer bg-dark position-relative">
    <div class="footer-middle">
        <div class="container position-static">
            <div class="row">
                <div class="col-lg-3 col-sm-6 pb-2 pb-sm-0 d-flex align-items-center">
                    <div class="widget m-b-3">
                        <img src="{{ isset(\CustomHelp::footer()['common']['logo_footer']) ? asset('/media/' . \CustomHelp::footer()['common']['logo_footer']) : asset('/enviro/media/logos/logo_enviros_putih_3.png') }}"
                            alt="Logo" width="202" height="54" class="logo-footer"
                            style="max-width: max-content!important">
                        {{-- <h2 style="color: white">Enviro</h2> --}}
                    </div><!-- End .widget -->
                </div><!-- End .col-lg-3 -->

                <div class="col-lg-4 col-sm-6 pb-4 pb-sm-0">
                    <div class="widget mb-2">
                        <h4 class="widget-title mb-1 pb-1">Kontak Kami</h4>
                        <ul style="padding-inline-start: 15px;">
                            <li>
                                <span class="contact-info-label"
                                    style="color: #ffff">Alamat:</span>{{ \CustomHelp::footer()['common']['address'] }}
                            </li>
                            <li>
                                <span class="contact-info-label" style="color: #ffff">Telepon:</span><a
                                    href="tel:">{{ \CustomHelp::footer()['common']['phone'] }}</a>
                            </li>
                            <li>
                                <span class="contact-info-label" style="color: #ffff">Email:</span> <a
                                    href="mailto:{{ \CustomHelp::footer()['common']['email'] }}">{{ \CustomHelp::footer()['common']['email'] }}</a>
                            </li>
                        </ul>
                        <div class="social-icons">
                            <a href="{{ \CustomHelp::footer()['common']['fb'] }}"
                                class="social-icon social-facebook icon-facebook" target="_blank" title="Facebook"></a>
                            <a href="{{ \CustomHelp::footer()['common']['twitter'] }}"
                                class="social-icon social-twitter icon-twitter" target="_blank" title="Twitter"></a>
                        </div><!-- End .social-icons -->
                    </div><!-- End .widget -->
                </div><!-- End .col-lg-3 -->

                <div class="col-lg-5 col-sm-6 pb-2 pb-sm-0">
                    <div class="widget">
                        <h4 class="widget-title pb-1">Layanan Pengguna</h4>

                        <ul class="links" style="padding-inline-start: 15px;">
                            <li><a href="{{ route('faq') }}">Tanya Jawab</a></li>
                            <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                            <li><a href="{{ route('privacy_policy') }}">Kebijakan Privasi</a></li>
                            <li><a href="{{ route('terms_condition') }}">Syarat & Ketentuan</a></li>
                        </ul>
                    </div><!-- End .widget -->
                </div><!-- End .col-lg-3 -->

            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .footer-middle -->

    <div class="container">
        <div class="footer-bottom d-sm-flex align-items-center bg-dark">
            <div class="footer-left">
                <span class="footer-copyright">Enviro. © 2023. All Rights Reserved</span>
            </div>

            <div class="footer-right ml-auto mt-1 mt-sm-0">
            </div>
        </div>
    </div><!-- End .footer-bottom -->
</footer>
