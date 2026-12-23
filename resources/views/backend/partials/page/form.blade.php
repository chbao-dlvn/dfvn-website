<div class="divider divider-left">
    <div class="divider-text font-bold">THÔNG TIN CHUNG</div>
</div>

<form method="post" action="{{route("admin.$routePage." . $action, $item ?? '')}}">
    @if($action == 'update')
        @method('patch')
    @endif
    @csrf

    @if(isset($formLayout))
        @include("backend.partials.form.$formLayout")
    @else
        @include("backend.partials.form.$routePage")
    @endif
    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>

</form>
