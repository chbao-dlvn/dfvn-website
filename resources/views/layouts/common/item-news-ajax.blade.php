<div onclick='window.location="{{ $data['link']??'#' }}"' class="card item-news cursor-pointer">
    <div class="card-body">
        <img class="lazy img-fluid w-100 card-img-top  {{ @$data['class-image'] }}" src="{{ $data['image'] }}"
             title="{!! config('global.title_img_default') !!}" alt="{{ @$alt ?? '' }}"
        />
        <p class="card-title">{{ $data['content']['title-1'] }}</p>
        <h3 class="card-title-2"><a {{ isset($data['target']) ? 'target="'.$data['target'].'"':'' }} href="{{ $data['link'] }}">{{ $data['content']['title-2'] }}</a></h3>
        <p class="publish_at">@include('frontend/partials/svg/calender')<span>{{ $data['content']['publish_at'] }}</span></p>
    </div>
</div>

