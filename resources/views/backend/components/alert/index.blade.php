@if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p>{{ $message }}</p>
    </div>
@endif

@if ($message = Session::get('error'))
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Có lỗi xảy ra vui lòng kiểm tra lại.<br><br>
        <p>{{ $message }}</p>
    </div>
@endif
