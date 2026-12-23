<div class="settings-tray-editable block block-block-content banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div>
                @if($fund == "dfvn-fix")
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="{{ __('common.banner.image_alt_'. $fund) }}" typeof="foaf:Image">
                @else
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-08/bannermanage.png?itok=OnUClDLD" width="1920" height="897" alt="{{ __('common.banner.image_alt_'. $fund) }}" typeof="foaf:Image">
                @endif
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('common.banner.title_' . $fund ) }}</h1>
            </div>
        </div>
    </div>
</div>