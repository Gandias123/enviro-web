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
                            <p id="mobile_desc">Klik tombol dibawah ini untuk melanjutkan</p>
                            <p id="desktop_desc">Silahkan melakukan login melalui aplikasi enviro</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 text-center" style="margin: 0 auto">
                            <a class="btn btn-sm btn-success" id="btn_open_app" target="_blank"
                                href="https://enviros.page.link/?link=https://enviros.page.link/testlink?id=0&apn=com.enviros.app&efr=0">
                                Lanjutkan
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <!-- End .main -->

        @include('frontend._partials.foot')

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const deviceType = detectDeviceType();
                const btn = document.getElementById("btn_open_app");
                const mobile_desc = document.getElementById("mobile_desc");
                const desktop_desc = document.getElementById("desktop_desc");
                btn.style.display = "none";
                mobile_desc.style.display = "none";
                desktop_desc.style.display = "none";

                if (deviceType == 'Mobile') {
                    mobile_desc.style.display = "unset";
                    btn.style.display = "unset";
                } else {
                    desktop_desc.style.display = "unset";
                }
            });

            function detectDeviceType() {
                if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                    return 'Mobile';
                } else if (/Tablet|iPad/i.test(navigator.userAgent)) {
                    return 'Tablet';
                } else {
                    return 'Desktop';
                }
            }
        </script>
</body>

</html>
