<div class="block block-block-content block-block-content304eb822-243d-42ae-9eac-b45d65e47126" style="position: initial;">
    <div class="content">
        <section class="ds-1col clearfix"></section>
        <div class="block slider">
            <div class="home-banner js-view-dom-id-34e5cd6be13704d90eede95061df46039d357b7b14d0c10c1c60811cf89e165d">
                <div data-settings="{&quot;grouping&quot;:[],&quot;row_class&quot;:&quot;item&quot;,&quot;default_row_class&quot;:true,&quot;uses_fields&quot;:false,&quot;items&quot;:1,&quot;itemsDesktop&quot;:[1199,4],&quot;itemsDesktopSmall&quot;:[979,3],&quot;itemsTablet&quot;:[768,2],&quot;itemsMobile&quot;:[479,1],&quot;singleItem&quot;:true,&quot;itemsScaleUp&quot;:false,&quot;slideSpeed&quot;:200,&quot;paginationSpeed&quot;:800,&quot;rewindSpeed&quot;:1000,&quot;autoPlay&quot;:true,&quot;stopOnHover&quot;:true,&quot;navigation&quot;:true,&quot;navigationText&quot;:[&quot;&quot;,&quot;&quot;],&quot;prevText&quot;:&quot;&quot;,&quot;nextText&quot;:&quot;&quot;,&quot;rewindNav&quot;:true,&quot;scrollPerPage&quot;:false,&quot;pagination&quot;:true,&quot;paginationNumbers&quot;:false,&quot;responsive&quot;:true,&quot;responsiveRefreshRate&quot;:200,&quot;mouseDrag&quot;:true,&quot;touchDrag&quot;:true,&quot;transitionStyle&quot;:&quot;fade&quot;}" class="owl-slider-wrapper owl-carousel">
                    @foreach ($slide as $item)
                    <div class="item">
                            {!! $item->title !!}
                        <div class="container-custom slider-description">
                            {!! $item->description !!}
                        </div>
                        <div class="container-custom slider-button">
                            {!! $item->linkto !!}
                        </div>
                        <div class="slider-image">
                            <div>
                                <img src="{{ $item->image }}" width="1920" height="897" alt="iTRUST" typeof="foaf:Image">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="scroll-info">{{ __('home-banner-slides.scroll_info') }}</div>
        </div>
    </div>
</div>
