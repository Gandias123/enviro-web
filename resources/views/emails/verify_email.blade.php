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
                        <td style="padding: 0 2.5em; text-align: left;">
                            <div class="text">
                                <h4>Klik tombol dibawah ini untuk melakukan verifikasi email anda.</h4>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">
                            <a class="btn btn-custom2" href="{{ $url }}">
                                Verifikasi Email
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="text-align: left;">
                            <div style="padding: 2.5em;">
                                <h4>Jika Anda tidak membuat akun, tidak diperlukan tindakan lebih lanjut. <br><br>
                                    Regards,<br>
                                    Laravel
                                </h4> <br>
                                <hr>
                                <h5>Jika Anda kesulitan mengklik tombol "Verifikasi Email", salin dan tempel URL di bawah
                                    ini ke browser web Anda: <a href="{{ $url }}" style="word-wrap: break-word;">
                                        {{ $url }} </a></h5>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <!-- 1 Column Text + Button : END -->
    </table>
@endsection
