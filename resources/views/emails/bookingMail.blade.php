@extends('emails.layouts.auth.app')

@section('content')
    <div style="background-color: white">

        <div style="min-width:600px;display:block;border-collapse:collapse;margin:0 auto;border:1px solid #e7e7e7;">
            <div style="max-width:90%">

                <table style="border-spacing:0;width:100%;background-color:transparent;margin:0;padding:20px" cellspacing="0"
                    cellpadding="0">

                    <tbody>

                        <tr style="margin:0;padding:0">

                            <td>

                                <img src="https://ci3.googleusercontent.com/meips/ADKq_NYDBncRz0jqbJ_kMMopOle55GyGkYD1upMLgNNHktNTph_0xf9xxy9WLJwcMx8uXui2sis-qd690YFbX6oN0uc_VMagIf-vGESGzLA=s0-d-e1-ft#https://enviro.xenopati.id/media/logo1692859238.png"
                                    alt="" width="200px;" style="margin:10px 0;" class="CToWUd" data-bit="iit">

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <p style="font-size:13px">

                                    Halo <b style="color:#212121">{{ $param_mail['name'] }}</b>,

                                </p>

                            </td>

                        </tr>

                        <tr style="margin:0;padding:0">

                            <td style="margin:0;padding:0">

                                <h5
                                    style="line-height:1.4;color:#212121;font-weight:700;font-size:20px;margin:0 0 20px;padding:0">

                                    @if ($status == 'payment')
                                        Pembayaran Telah Dikirim
                                    @else
                                        @if ($param_mail['booking_status_id'] == 'Menunggu Pembayaran')
                                            Menunggu pembayaran melalui Bank {{ $param_mail['bank'] }}
                                        @elseif($param_mail['booking_status_id'] == 'Lunas')
                                            Pembayaran Telah Diterima
                                        @endif
                                    @endif

                                </h5>

                                <p
                                    style="font-weight:normal;color:rgba(49,53,59,0.96);font-size:14px;line-height:1.5;margin:0">

                                    @if ($status == 'payment')
                                        Menunggu Verifikasi Admin
                                    @else
                                        @if ($param_mail['booking_status_id'] == 'Menunggu Pembayaran')
                                            Segera lakukan pembayaran pesananmu dengan detail sebagai berikut:
                                        @endif
                                    @endif

                                </p>

                            </td>

                        </tr>

                    </tbody>

                </table>

                <table style="padding:0 20px;width:100%;margin-bottom:20px" cellspacing="0" cellpadding="0">

                    <tbody>
                        <tr>

                            <td>

                                <table style="background:#f3f4f5;border-radius:8px;padding:20px;width:100%" cellspacing="0"
                                    cellpadding="0">

                                    <tbody>
                                        <tr style="vertical-align:top;padding-bottom:10px">

                                            <td width="30%" style="padding:15px 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    Total Bayar

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:15px 0 0 0">

                                                <p style="margin:0">

                                                    <b style="color:#fa591d;font-size:14px">

                                                        {{ rupiah($param_mail['total_bill']) }}

                                                    </b>

                                                </p>

                                            </td>

                                        </tr>

                                        <tr style="vertical-align:top">

                                            <td width="30%" style="padding:0 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    Metode Pembayaran

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:0 0 0 0">

                                                <p style="margin:0 0 8px 0">

                                                    <span style="color:rgba(49,53,59,0.96);font-weight:bold;font-size:14px">

                                                        Bank {{ $param_mail['bank'] }}

                                                    </span>



                                                </p>

                                            </td>

                                        </tr>

                                        <tr style="vertical-align:top">

                                            <td width="30%" style="padding:0 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    No. Invoice

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:0 0 0 0">

                                                <p style="margin:0 0 8px 0">

                                                    <span style="color:#fa591d;font-size:14px">

                                                        {{ $param_mail['inv_no'] }}

                                                    </span>

                                                </p>

                                            </td>

                                        </tr>

                                        <tr style="vertical-align:top">

                                            <td width="30%" style="padding:0 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    Sport Center

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:0 0 0 0">

                                                <p style="margin:0 0 8px 0">

                                                    <span style="color:#fa591d;font-size:14px">

                                                        Sport Center Test

                                                    </span>

                                                </p>

                                            </td>

                                        </tr>

                                        <tr style="vertical-align:top">

                                            <td width="30%" style="padding:0 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    Status Pemesanan

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:0 0 0 0">

                                                <p style="margin:0 0 8px 0">

                                                    <span style="color:#fa591d;font-size:14px;font-weight:bold">

                                                        {{ $param_mail['booking_status_id'] }}

                                                    </span>

                                                </p>

                                            </td>

                                        </tr>

                                        <tr style="vertical-align:top">

                                            <td width="30%" style="padding:0 0 0 0">

                                                <p style="color:rgba(49,53,59,0.68);font-size:12px;margin:0">

                                                    Status Pembayaran

                                                </p>

                                            </td>

                                            <td width="70%" style="padding:0 0 0 0">

                                                <p style="margin:0 0 8px 0">

                                                    <span style="color:#fa591d;font-size:14px;font-weight:bold">

                                                        {{ $param_mail['payment_status_id'] }}

                                                    </span>

                                                </p>

                                            </td>

                                        </tr>

                                    </tbody>
                                </table>

                            </td>

                        </tr>

                    </tbody>
                </table>

                <table style="padding:0 20px;margin:0;width:100%" cellspacing="0" cellpadding="0">

                    <tbody>

                        <tr>

                            <td colspan="2">

                                <h2
                                    style="font-size:16px;font-weight:bold;color:rgba(49,53,59,0.96);margin:0;margin-bottom:10px;font-size:18px">

                                    Ringkasan Pembayaran

                                </h2>

                            </td>

                        </tr>



                        <tr>

                            <td style="color:rgba(49,53,59,0.68);font-size:14px;margin-bottom:8px">

                                Total Harga

                            </td>

                            <td
                                style="color:rgba(49,53,59,0.68);font-size:14px;padding:6px 0;text-align:right;font-weight:bold;color:rgba(49,53,59,0.96)">

                                {{ rupiah($param_mail['total_price']) }}

                            </td>

                        </tr>



                        <tr>

                            <td style="color:rgba(49,53,59,0.68);font-size:14px;margin-bottom:8px">

                                Total Diskon

                            </td>

                            <td
                                style="color:rgba(49,53,59,0.68);font-size:14px;padding:6px 0;text-align:right;font-weight:bold;color:rgba(49,53,59,0.96)">

                                {{ rupiah($param_mail['discount']) }}

                            </td>

                        </tr>

                        <tr>

                            <td colspan="2">

                                <span
                                    style="display:block;width:100%;height:1px;padding:0;background:#e5e7e9;margin:10px 0"></span>

                            </td>

                        </tr>

                        <tr>

                            <td style="color:rgba(49,53,59,0.68);font-size:14px;margin-bottom:8px">



                            </td>

                            <td
                                style="color:rgba(49,53,59,0.68);font-size:14px;padding:6px 0;text-align:right;font-weight:bold;color:rgba(49,53,59,0.96)">



                            </td>

                        </tr>


                        <tr>

                            <td style="font-size:14px;font-weight:bold;padding-bottom:16px">

                                Total Bayar

                            </td>

                            <td style="font-size:14px;font-weight:bold;padding-bottom:16px;text-align:right;color:#fa591d">

                                {{ rupiah($param_mail['total_bill']) }}

                            </td>

                        </tr>



                    </tbody>

                </table>

                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                    style="margin:auto;">

                    <tbody>
                        <tr>

                            <td
                                style="padding:20px 20px 0;background:#f3f4f5;font-family:sans-serif;font-size:12px;line-height:18px;color:#393d43">

                                <p style="margin:0">E-mail ini dibuat otomatis, mohon tidak membalas. Jika butuh bantuan,
                                    silakan <a href="" style="text-decoration:none;color:#ffae00;font-weight:bold"
                                        target="_blank" data-saferedirecturl="">hubungi
                                        Admin Enviro</a>.</p>

                            </td>

                        </tr>

                        <tr>

                            <td style="padding:32px 20px 0;background:#f3f4f5">

                                <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                    width="100%">

                                    <tbody>
                                        <tr>

                                            <td valign="top" width="60%">

                                                <table role="presentation" cellspacing="0" cellpadding="0"
                                                    border="0" width="100%">

                                                    <tbody>
                                                        <tr>

                                                            <td
                                                                style="font-family:sans-serif;font-size:12px;line-height:18px;color:#73767a">

                                                                <p style="margin:0">Download Aplikasi Enviro</p>

                                                            </td>

                                                        </tr>

                                                        <tr>

                                                            <td style="padding:8px 0">

                                                                <a href="" style="text-decoration:none"
                                                                    target="_blank" data-saferedirecturl="">

                                                                    <img src="https://ci3.googleusercontent.com/meips/ADKq_NbxLs2lyuRdRWu1T4xE9vsS1uB7za1fXYm_iinM0L6BZRVyDvcv528oeNabAWqlT4V0heIwrJCcPOvFXZQ9Sm6jLkZ3NtQP0cn2Yk9zkWAhHCVWS7KhcBc1qg=s0-d-e1-ft#https://images.tokopedia.net/img/blog/promo/2020/05/img-appstore.jpg"
                                                                        width="135" height="40" alt="banner"
                                                                        style="display:inline-block;width:100%;height:40px;max-width:135px;margin:auto"
                                                                        class="CToWUd" data-bit="iit">

                                                                </a>

                                                                <a href="https://play.google.com/store/apps/details?id=com.enviros.app"
                                                                    style="text-decoration:none" target="_blank"
                                                                    data-saferedirecturl="">

                                                                    <img src="https://ci3.googleusercontent.com/meips/ADKq_NasCWRzrsvHzeOh5z8sSJQqGS6nv_TEx_jeFlTQWjMeGRdSeiFy_XaOfM5M9aBqKRS77eOAeKIAfW8SA9Tb8xjzgeHg5uBFmDD4bxTa6mpaiWOyyaL1ocrAalk=s0-d-e1-ft#https://images.tokopedia.net/img/blog/promo/2020/05/img-playstore.jpg"
                                                                        width="135" height="40" alt="banner"
                                                                        style="display:inline-block;width:100%;height:40px;max-width:135px;margin:auto"
                                                                        class="CToWUd" data-bit="iit">

                                                                </a>

                                                            </td>

                                                        </tr>

                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                            </td>

                        </tr>

                        <tr>

                            <td style="padding:24px 20px 0;background:#ffffff">

                                <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                    width="100%" style="border-top:1px solid #e5e7e9">

                                    <tbody>
                                        <tr>

                                            <td
                                                style="padding:4px 0 24px;font-family:sans-serif;font-size:12px;line-height:18px;color:#bdbec0;text-align:center">

                                                <center>
                                                    <p style="margin:0">2024, Enviro</p>
                                                </center>

                                            </td>

                                        </tr>

                                    </tbody>
                                </table>

                            </td>

                        </tr>

                    </tbody>
                </table>

            </div>

        </div>
    </div>
@endsection
