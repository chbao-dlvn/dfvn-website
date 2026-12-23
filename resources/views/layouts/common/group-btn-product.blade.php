<?php
    $url = '#cal-fee-box';

    if(request()->route('postId') !== "49" && request()->route('postId') !== "50" &&
        request()->route('postId') !== "61" && request()->route('postId') !== "58" && request()->route('postId') !== "52" &&
        request()->route('postId') !== "51" && request()->route('postId') !== "68"){
        $url = '/lap-ke-hoach-bao-hiem';
    }
?>

<div class="swap-apply swap-apply1">
    <div class="btn-apply">
        <div class="text">
            <a href="{{ $url }}"><span>Thử tính phí</span></a>
        </div>

        <div class="icon">
            <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <rect width="38" height="38" fill="url(#pattern0)"/>
                <defs>
                    <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                        <use xlink:href="#image0_1121_17684" transform="scale(0.03125)"/>
                    </pattern>
                    <image id="image0_1121_17684" width="32" height="32" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAABjElEQVRYR+1WgW3CMBCMJ6Aj0AloJwA2aCconaBlAsQEwAbZADZomICMEDZIJ0jvkC0ZEhPnbTVqlUgvknD2n+/P8auk50v1nD8ZCNQUqKrqCWXZIGaRy5NhvqVSKrfnbSJAwCRycjNdBgLzNgIVAQBG9QeUbZy3SYEgAsiTgv8B/A/2Sn+FAJLQN1+IIwhceejvEgBzlylfjcxa9jeHcefAZWIFeifQZTv+Tw90UYDYXrfhPbJiE3ZVwIUXE8DAB54N2EpHM7k2W453pS/BEAJbJPlApEj4bu35HZ4/dd1f8LtvIFMA86gxsrNAr5bf9RGiQIwR34iZOVqBcRE4A0M8zSkjoAezRzhZK3y+PdfbShFKIEUC+1N7KYflCRJcIegX++L5vw5SAMxZZ3ZIlJ339ATLwe6G95TXYGpCmL5CrAAGLnTSS811y5aRDJ6pDAlw5VTh9iotn8g90FZfn//FCvhM7oPpQoDyTn0mFWBqnZKrLae5YpPgl5S+ud+WC1YVNCRq6y1hMhD4AYkYNTBydDHwAAAAAElFTkSuQmCC"/>
                </defs>
            </svg>

        </div>

    </div>
</div>
<div class="swap-apply swap-apply2">
    <div class="btn-apply">
        <div class="text">
            <a href="#formSupport"><span>Hỗ trợ</span></a>
        </div>

        <div class="icon">
            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}"
                 class="img-fluid"
                 src="{{ Vite::asset('resources/frontend/images/common/forum1.png') }}"/>

        </div>

    </div>
</div>

