<div class="block block-system block-system-breadcrumb-block">
    <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ $lang }}/">{{ __('contact-us.home') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ $lang }}/who-we-are/about-us">{{ __('contact-us.about_us') }}</a>
            </li>
            @if($function == "contact-us")
            <li class="breadcrumb-item">
                <a href="{{ $lang }}/who-we-are/contact-us">{{ __('contact-us.contact_us') }}</a>
            </li>
            @endif
        </ol>
    </nav>
</div>