<!DOCTYPE html>
<html lang="en">

<head>
    @include('frontend._partials.head')
</head>

<body>
    <div class="page-wrapper">
        <!-- End .header -->

        <main class="main">
            <section class="container">
                <div class="mb-3 mt-4">
                    <div class="row">

                        <div class="col-md-12 text-center">
                            <img src="{{ asset('/enviro/media/logos/favicon.png') }}" alt=""
                                style="width: 170px;position: relative;
                            left: 50%;
                            top: 50%;
                            transform: translate(-50%, -50%);
                            padding-bottom: 50px">
                            <h2 class="contact-title font2 mt-2 mb-2"><strong>Akun anda berhasil diverifikasi</strong>
                            </h2>
                            <p id="desktop_desc">Silahkan melakukan login menggunakan akun yang telah dikirimkan melalui
                                email anda</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 text-center" style="margin: 0 auto">
                            <a class="btn btn-sm btn-success" id="btn_open_app" target="_blank"
                                href="{{ url('/login') }}">
                                Login
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <!-- End .main -->

        @include('frontend._partials.foot')
</body>

</html>
