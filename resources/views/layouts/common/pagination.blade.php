@push('styles')
    @vite([
        "resources/frontend/sass/page/partials/_pagination.scss"
    ])
@endpush
<nav aria-label="Page navigation">
    <?php
    $link_limit = isset($linkLimit) ? $linkLimit : 6;
    ?>
    @if (isset($data) && $data->lastPage() > 1)
        <ul class="pagination d-sm-flex justify-content-center">
            <a class="page-link" {{ ($data->currentPage() == 1) ? "" : " href=".$data->url($data->currentPage() - 1)."" }}>
                <li class="page-item svg-black-stroke">
                        <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.5 1L1 5L5.5 9" stroke="black"/>
                        </svg>
                </li>
            </a>
            @for ($i = 1; $i <= $data->lastPage(); $i++)
                <?php
                $half_total_links = floor($link_limit / 2);
                $from = $data->currentPage() - $half_total_links;
                $to = $data->currentPage() + $half_total_links;
                if ($data->currentPage() < $half_total_links) {
                    $to += $half_total_links - $data->currentPage();
                }
                if ($data->lastPage() - $data->currentPage() < $half_total_links) {
                    $from -= $half_total_links - ($data->lastPage() - $data->currentPage()) - 1;
                }
                ?>
                @if ($from < $i && $i < $to)
                    <a class="page-link {{ ($data->currentPage() == $i) ? ' active' : '' }}" href="{{ $data->url($i) }}">
                        <li class="page-item">
                           {{ $i }}
                        </li>
                    </a>
                @endif
            @endfor
<!--            --><?php //dd($data->currentPage() ,$data->lastPage())?>
            <a class="page-link" {{ ($data->currentPage() == $data->lastPage()) ? "" : " href=".$data->url($data->currentPage() + 1)."" }}>
                <li class="page-item svg-black-stroke">
                        <svg width="7" height="10" viewBox="0 0 7 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 8.99999L5.5 4.99999L1 0.999992" stroke="black"/>
                        </svg>
                </li>
            </a>
        </ul>
    @endif
</nav>
