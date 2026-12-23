@extends('backend.layouts.app')
@section('title', __('Đổi mật khẩu'))

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Thay đổi mật khẩu') }}: <h5>{{Auth::user()->email}}</h5></div>

                    <form id="formJs">
                        @csrf
                        <div class="card-body">
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @elseif (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="oldPasswordInput" class="form-label">Mật khẩu hiện tại*</label>
                                <div class="d-flex align-items-center">
                                    <input id="old_password" name="old_password" type="password" class="form-control @error('old_password') is-invalid @enderror" id="oldPasswordInput"
                                           value="{{old('old_password')}}"  placeholder="Mật khẩu hiện tại">
                                    <span class="password-showhide p-2">
                                        <a href="javascript:void(0)" data-id="old_password" class="show-password"><i class="bi bi-eye"></i></a>
                                        <a href="javascript:void(0)" data-id="old_password" class="hide-password" style="display: none"><i class="bi bi-eye-slash"></i></a>
                                    </span>
                                </div>
                                @error('old_password')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="newPasswordInput" class="form-label">Mật khẩu mới*</label>
                                <p>Password cần chứa ít nhất 8 ký tự bao gồm: <br>- ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)</p>
                                <div class="d-flex align-items-center">
                                    <input id="new_password" name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" id="newPasswordInput"
                                           value="{{old('new_password')}}"  placeholder="Mật khẩu mới">
                                    <span class="password-showhide p-2">
                                        <a href="javascript:void(0)" data-id="new_password" class="show-password"><i class="bi bi-eye"></i></a>
                                        <a href="javascript:void(0)" data-id="new_password" class="hide-password" style="display: none"><i class="bi bi-eye-slash"></i></a>
                                    </span>
                                </div>
                                @error('new_password')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="confirmNewPasswordInput" class="form-label">Nhập lại Mật khẩu mới*</label>
                                <div class="d-flex align-items-center">
                                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" class="form-control" id="confirmNewPasswordInput"
                                           value="{{old('new_password_confirmation')}}"  placeholder="Nhập lại Mật khẩu mới">
                                    <span class="password-showhide p-2">
                                        <a href="javascript:void(0)" data-id="new_password_confirmation" class="show-password"><i class="bi bi-eye"></i></a>
                                        <a href="javascript:void(0)" data-id="new_password_confirmation" class="hide-password" style="display: none"><i class="bi bi-eye-slash"></i></a>
                                    </span>
                                </div>
                                @error('new_password_confirmation')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="card-footer">
                            <button onclick="event.preventDefault();luu();"  class="btn btn-success">Lưu</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

        <script>
            function luu(){
                //document.getElementById('publish_news').submit();
                var formData = $("#formJs").serializeArray();

                fetch(`{{route('admin.users.update-password')}}`,{
                    method: "POST",
                    credentials: "same-origin",
                    body: JSON.stringify(formData),
                    dataType : 'json',
                    headers: {
                        "Content-Type": "application/json",
                        "X-Csrf-Token": '{{ csrf_token() }}'
                    },
                })
                    .then(response => response.json())
                    .then(response => {
                        console.log(response);
                       if(response.error == 1){
                           return alert(response.mss);
                       }
                        alert(response.mss);
                        location.reload();
                    })
            }
        </script>

@endsection
