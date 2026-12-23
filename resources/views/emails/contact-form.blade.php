
<!DOCTYPE html>
<html  xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html charset=UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daiichi life</title>
    <style>
        .ExternalClass {width: 100%;}
        .body-padding{
            padding: 0 25px;
        }
        .footer-padding{
            padding: 0 10px;
        }
        @media (min-width:720px){
            .body-padding{
                padding: 0 68px !important;
            }
            .footer-padding{
                padding: 0 39px !important;
            }
        }
        *[x-apple-data-detectors],  /* iOS */
        .unstyle-auto-detected-links{
            border-bottom: 0 !important;
            cursor: default !important;
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }
    </style>
</head>

<body style="font-family: sans-serif; font-weight: 300; color: #2F3340; background-color: #FFFFFF;display: flex;justify-content: center">
    <div>
        <table style="width:640px; max-width: 640px;border-spacing: 0; border-collapse: collapse;">

            <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                <td style="width:640px; max-width: 640px;margin: 0 auto;">
                    <table style="width:640px; max-width: 640px;margin: 0 auto;border-spacing: 0; border-collapse: collapse;">
                        <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                            <td style="height: 30px"></td>
                        </tr>
                        <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                            <td style="text-align:center;" align="center">
                                <a title="Daiichi Life Vietnam Fund Management Company" href="https://dfvn.com.vn/">
                                    <img src="{{url('/dfvn/sites/default/files/logo_1.svg')}}" width="95"/>
                                </a>
                            </td>
                        </tr>

                        <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                            <td style="text-align: center;">
                                <table style="width:100%;">
                                    <tr>
                                        <td style="width: 40px;"></td>
                                        <td><hr style="border: 0.1px solid #E3E0DC; text-align: center;"/></td>
                                        <td style="width: 40px;"></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                            <td style="height: 15px"></td>
                        </tr>
                        <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                            <td>
                                <table>
                                    <tr>
                                        <td class="body-padding">
                                            <p style="font-size: 14px;">Kính gửi Quý khách <b>{{ $name }}</b>,</p>
                                            <p style="font-size: 14px;">
                                                Cảm ơn Quý khách đã liên hệ Daiichi Life Vietnam Fund Management Company.
                                            </p>
                                            <p style="font-size: 14px;">
                                                Thông tin Quý khách đã cung cấp:
                                            </p>

                                            <table>
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Họ tên: <b>{{ $name }}</b></td></tr>
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Số điện thoại: <b>{{ $phone }}</b></td></tr>
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Email: <b>{{  $email }}</b></td></tr>
                                                @if($contact_time)
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Thời gian liên lạc: <b>{{  $contact_time }}</b></td></tr>
                                                @else
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Tiêu đề: <b>{{  $title }}</b></td></tr>
                                                @endif
                                                <tr><td>&bull;</td><td style="font-size: 14px;">Yêu cầu: <b>{{ $request_consultant }}</b></td></tr>
                                            </table>

                                            <p style="font-size: 14px;">
                                                Daiichi Life Vietnam Fund Management Company sẽ liên hệ Quý khách trong thời gian sớm nhất.
                                            </p>

                                            <p style="font-size: 14px;">
                                                Trân trọng,
                                            </p>
                                            <p style="font-size: 14px;">
                                                <b>Daiichi Life Vietnam Fund Management Company</b>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                    </table>
                </td>
            </tr>

            <tr style="width:640px; max-width: 640px;margin: 0 auto;background-color:#fbf7f4;">
                <td style="width:640px; max-width: 640px;margin: 0 auto;">

                    <table style="width:640px; max-width: 640px;margin: 0 auto;">
                        <tr>
                            <td class="footer-padding">
                                <table style="width: 100%;background-color:#fbf7f4;border-spacing: 0; border-collapse: collapse;">
                                    <tr>
                                        <td style="text-align: center; height: 40px;">
                                            <hr style="border: 0.1px solid #E3E0DC;"/>
                                            <a href="https://dfvn.com.vn/" target="_blank">Daiichi Life Vietnam Fund Management Company - DFVN</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                </td>
            </tr>

        </table>
    </div>
</body>
</html>
