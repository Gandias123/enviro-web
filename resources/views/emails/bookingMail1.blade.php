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
                                <h4>Berikut Terkait Informasi Pemesanan.</h4>
                            </div>
                        </td>
                    </tr>

                </table>
                <table role="presentation" border="1" cellpadding="0" cellspacing="0" width="90%">
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Nama</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['name'] }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Tanggal</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['date'] }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">No. Invoice</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['inv_no'] }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Total Harga</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ rupiah($param_mail['total_price']) }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Diskon</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ rupiah($param_mail['discount']) }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Total Tagihan</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ rupiah($param_mail['total_bill']) }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Bank</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['bank'] }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Nomor Rekening</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['account_no'] }}</h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Status Pemesanan</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['booking_status_id'] }}
                            </h5>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 30%;">
                            <h5 style="margin-bottom: 5px;margin-left:5px;">Status Pembayaran</h5>
                        </td>
                        <td>
                            <h5 style="margin-bottom: 5px;margin-left:5px;">{{ $param_mail['payment_status_id'] }}
                            </h5>
                        </td>
                    </tr>
                </table>
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td style="text-align: left;">
                            <div style="padding: 2.5em;">
                                @if ($type_user == 'user')
                                    <h4>Simpan email ini sebagai referensi transaksi Anda. Terima kasih telah melakukan
                                        pemesanan di
                                        aplikasi Enviro.<br><br>
                                        Regards,<br>
                                        Enviro
                                    </h4>
                                @else
                                    <h4>Terdapat Transaksi baru dan Silahkan verifikasi informasi transaksi diatas.<br><br>
                                        Regards,<br>
                                        Enviro
                                    </h4>
                                @endif
                                <br>
                                <hr>
                                {{-- <h5>Jika Anda kesulitan mengklik tombol "Verifikasi Email", salin dan tempel URL di bawah
                                    ini ke browser web Anda: <a href="" style="word-wrap: break-word;"></a></h5> --}}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr><!-- end tr -->
        <!-- 1 Column Text + Button : END -->
    </table>
@endsection
