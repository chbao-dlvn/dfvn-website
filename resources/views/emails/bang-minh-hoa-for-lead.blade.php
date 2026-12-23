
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

<body style="font-family: sans-serif; font-weight: 300; color: #2F3340; background-color: #FFFFFF;">

<table style="margin-left:auto;margin-right:auto; width:640px; max-width: 640px;background-color:#fbf7f4;border-spacing: 0; border-collapse: collapse;">

    <tr>
        <td>
            <table  style="max-width: 640px;background-color:#fbf7f4;border-spacing: 0; border-collapse: collapse;">
                <tr>
                    <td style="height: 30px"></td>
                </tr>
                <tr>
                    <td style="text-align:center;" align="center">
                        <a href="https://daiichilife.com.vn ">
                            <img src="{{url('storage/files/1/email/dai-ichi-logo.png')}}" width="95"/>
                        </a>
                    </td>
                </tr>

                <tr>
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
                <tr>
                    <td style="height: 15px"></td>
                </tr>
                <tr>
                    <td>
                        <table>
                            <tr>
                                <td class="body-padding">
                                    <p style="font-size: 14px;">Kính gửi Quý khách <b>{{ $name }}</b>,</p>
                                    <p style="font-size: 14px;">
                                        Cảm ơn Quý khách đã quan tâm đến Giải pháp bảo hiểm <b>{{  $product_insurance }}</b> của Daiichi Life Việt Nam.
                                    </p>
                                    <p style="font-size: 14px;">
                                        Thông tin Quý khách đã cung cấp:
                                    </p>
                                    <table>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Họ tên: <b>{{ $name }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Số điện thoại: <b>{{ $phone }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Email: <b>{{  $email }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Giới tính: <b>{{  $sex }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Tỉnh/Thành phố: <b>{{ $province }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Quận/Huyện: <b>{{ $district }}</b></td></tr>
                                    </table>

                                    <p style="font-size: 14px;">
                                        Dựa trên thông tin Quý khách đã cung cấp, chúng tôi kính gởi <b>Tài liệu minh họa *</b> chi tiết như sau:
                                    </p>

                                    <table>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Người được bảo hiểm: <b>{{ $name }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Ngày tháng năm sinh: <b>{{ $DOB }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Thu nhập: <b>{{ $income }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Giải pháp bảo hiểm: <b>{{  $product_insurance }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">Thời gian bảo hiểm: <b>{{ $date_insurance }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">{{ ($product_insurance == "An Nhàn Hưu Trí" || $product_insurance == "Hưng Nghiệp Hưu Trí" ) ? "Phí bảo hiểm: " : "Tổng phí: " }} <b>{{ $fee_insurance }}</b></td></tr>
                                        <tr><td>&bull;</td><td style="font-size: 14px;">{{ ($product_insurance == "An Nhàn Hưu Trí" || $product_insurance == "Hưng Nghiệp Hưu Trí" ) ? "Tổng quyền lợi hưu trí tương lai: " : "Tổng mức bảo vệ: " }} <b>{{ $totalMoney }}</b></td></tr>

                                    </table>

                                    <p> </p>
                                    <?php if($link_pdf !== ""):?>
                                        <p style="font-size: 14px;">
                                            Quý khách vui lòng tải Tài liệu minh họa* ở đường link bên dưới.
                                        </p>
                                        <i style="font-size: 12px;">
                                            *Tài liệu minh hoạ sản phẩm này được xuất từ website của Daiichi Life Việt Nam và chỉ có giá trị tham khảo, không phải là một phần của bất kỳ hợp đồng bảo hiểm nào.
                                        </i>


                                        <p style="font-size: 18px;text-align: center;"><b>Nhận kết quả minh họa</b></p>
                                        <p style="text-align: center;">
                                            <a target="_blank" href="{{ $link_pdf }}">
                                                <img src="https://daichi.starseed.fr/storage/files/1/email/download-bang-minh-hoa.png" width="142px;" />
                                            </a>
                                        </p>
                                    <?php endif;?>

                                    <p style="font-size: 14px;">
                                        Daiichi Life Việt Nam sẽ liên hệ Quý khách để tư vấn trong thời gian sớm nhất.
                                    </p>
                                    <p style="font-size: 14px;">
                                        Trân trọng,
                                    </p>
                                    <p style="font-size: 14px;">
                                        <b>Daiichi Life Việt Nam</b>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

            </table>
        </td>
    </tr>

    <tr>
        <td style="height: 25px;"></td>
    </tr>

    <tr>
        <td>
            <img src="{{url('storage/files/1/email/footer-email3.png')}}" style="vertical-align: bottom; width: 100%;"/>
        </td>
    </tr>

    <tr>
        <td style="font-weight: 300; font-size: 12px; mso-line-height-rule:exactly;">

            <table>
                <tr>
                    <td class="footer-padding">
                        <table style="max-width: 640px;background-color:#fbf7f4;border-spacing: 0; border-collapse: collapse;">
                            <tr>
                                <td>
                                    <table  style="font-weight: 500; width: 100%;">
                                        <tr>
                                            <td style="width:50%">THÔNG TIN LIÊN HỆ</td>
                                            <td style="width:50%; text-align: right;">KẾT NỐI VỚI<br>DAIICHI LIFE VIỆT NAM</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table style="width: 100%;">
                                        <tr>
                                            <td style="width:65%; text-decoration: none !important; color: #000000; !important;">
                                                Tòa nhà <span style="font-weight: 400;">Daiichi Life,</span> <a class="unstyle-auto-detected-links" style="text-decoration: none !important; color: #000000; !important;">149-151 Nguyễn Văn Trỗi, Phường 11, Quận Phú Nhuận, TP Hồ Chí Minh</a>
                                            </td>
                                            <td style="width:35%;text-align: right;">
                                                <table style="width:100%;">
                                                    <tr>
                                                        <td style="width: 65px;">
                                                            <a href="https://www.facebook.com/DaiichiLife.Vietnam/" style="text-decoration: none;">
                                                                <img src="{{url('storage/files/1/email/FacebookLogo.png')}}" width="20">
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="https://www.linkedin.com/company/dai-ichi-life-vietnam/" style="text-decoration: none;">
                                                                <img src="{{url('storage/files/1/email/LinkedinLogo.png')}}" width="20">
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="https://www.youtube.com/@DaiichiLifeVietNamOfficial" style="text-decoration: none;">
                                                                <img src="{{url('storage/files/1/email/YoutubeLogo.png')}}" width="20">
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="https://zalo.me/3066377449309660018" style="text-decoration: none;">
                                                                <img src="{{url('storage/files/1/email/ZaloLogo.png')}}" width="20">
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table>
                                        <tr>
                                            <td>
                                                <table>
                                                    <tr>
                                                        <td style="width: 25px;">
                                                            <img src="{{url('storage/files/1/email/Phone.png')}}" width="18" style="vertical-align: bottom;"></td>
                                                        <td>
                                                            <a href="tel:(028) 3810 0888" style="text-decoration: none;  color: #2F3340;">
                                                                (028) 3810 0888
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td  style="width: 25px;">
                                                            <img src="{{url('storage/files/1/email/EnvelopeSimple.png')}}" width="18" style="vertical-align: bottom;"></td>
                                                        <td>
                                                            <a href="mailto:customer.services@daiichilife.com.vn" style="text-decoration: none; color: #2F3340;">
                                                                customer.services@daiichilife.com.vn
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>

                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="text-align: center; height: 40px;">
                                    <hr style="border: 0.1px solid #E3E0DC;"/>
                                    © 2023 Bản quyền thuộc về Công ty TNHH Bảo hiểm Nhân thọ <b>Daiichi Việt Nam</b>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </td>
    </tr>



</table>

</body>
</html>
