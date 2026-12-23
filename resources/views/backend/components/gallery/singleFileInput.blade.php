<?php
$arrValue = explode('.', $value);
?>
@if(!isset($arrValue[1]) || ($arrValue[1] !== 'pdf' && $arrValue[1] != 'json'))
<div class="row gallery" data-bs-toggle="modal" data-bs-target="#singleFileInput-{{$name}}">
    <div class="col-6 col-sm-6 col-lg-3 mt-2 mt-md-0 mb-md-0 mb-2">
        <a href="javascript:void(0)">
            <div id="holder-{{$name}}"  style="margin-top:15px;height:100%;">
                @if ($value)
                    <img
                        src="{{ $value }}"
                        alt="{{ $value }}"
                        style="height:100px"
                        data-bs-target="#Gallerycarousel"
                        data-bs-slide-to="0"/>
                @endif
            </div>
        </a>
    </div>
</div>
<div class="modal fade" id="singleFileInput-{{$name}}" tabindex="-1" role="dialog" aria-labelledby="singleFileInputModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="singleFileInputModalTitle">{{$value}}</h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                        aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="holderModal-{{$name}}"  style="margin-top:15px;height:100%;">
                    <img
                        src="{{ $value }}"
                        alt="{{ $value }}"
                        style="width:100%"
                        data-bs-target="#Gallerycarousel"
                        data-bs-slide-to="0">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
