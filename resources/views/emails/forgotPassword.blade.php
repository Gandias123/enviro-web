@extends('emails.layouts.auth.app')

@section('content')
    <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
            <td valign="top" class="bg_white" style="padding: 1em 2.5em 0 2.5em;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td class="logo" style="text-align: center;">
                            <h1><a href="#">Enviro</a></h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <tr>
            <td valign="middle" class="hero bg_white" style="padding: 2em 0 4em 0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="padding: 0 2.5em; text-align: center; padding-bottom: 3em;">
                            <div class="text">
                                <h2>Reset Password Akun Anda</h2>
                                <h3>Masukkan kode di bawah ini untuk memverifikasi permintaan reset password Anda di
                                    aplikasi</h3>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">
                            <div class="text-author">
                                <h1>{{ $token }}</h1>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="text-align: left;">
                            <div style="padding: 2.5em;">


                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <!-- 1 Column Text + Button : END -->
    </table>
@endsection
