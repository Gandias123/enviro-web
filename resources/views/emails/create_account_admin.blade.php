@extends('emails.layouts.auth.app')

@section('content')
    <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
            <td valign="top" class="bg_white" style="padding: 1em 2.5em 0 2.5em;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td class="logo" style="text-align: center;">
                            <h1><a href="#"><img
                                        src="{{ isset(\CustomHelp::metatag()['logo']) ? asset('/media/' . \CustomHelp::metatag()['logo']) : 'Raga Sport' }}"
                                        alt="Enviro" style="width: 35%;margin: 25px auto;"></a></h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <tr>
            <td valign="middle" class="hero bg_white" style="padding: 2em 0 4em 0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="padding: 0 2.5em; text-align: center;">
                            <div class="text">
                                <h3>Pembuatan Akun Pengelola Sport Center</h3>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 2.5em; text-align: center;">
                            <div class="text">
                                <h4>Lakukan verifikasi email terlebih dahulu melalui tombol dibawah ini.</h4>
                                <h4><a class="btn btn-custom2" href="{{ @$url }}">Verifikasi Email</a></h4>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 2.5em; text-align: left;">
                            <div class="text">
                                <h4>Gunakan akun dibawah ini untuk login setelah melakukan verifikasi email</h4>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 2.5em; text-align: left;">
                            <div class="text">
                                <span style="color: black">Username: {{ @$email }}</span> <br>
                                <span style="color: black">Password: {{ @$password }}</span>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <!-- 1 Column Text + Button : END -->
    </table>
@endsection
