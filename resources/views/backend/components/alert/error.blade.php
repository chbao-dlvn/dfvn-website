@if (count($errors) > 0)
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Có lỗi xảy ra vui lòng kiểm tra lại.<br><br>
        <ul>
            @foreach ($errors->getMessages() as $k => $v)
                <li>
                    {{$k}} :
                    @foreach ($v as $error)
                        {{ $error }}
                    @endforeach
                </li>
            @endforeach
        </ul>
    </div>
@endif
