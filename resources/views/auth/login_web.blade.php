@extends('layouts.default')
@section('title','用户登录')

@section('content')
    <div class="offset-md-2 col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-center pt-3">
                <h5>用户登录</h5>
            </div>
            <div class="card-body">
                @include('shared._errors')
                <form action="{{route('login')}}" method="POST">
                    @csrf
                    <div class="mt-3">
                        <label for="email">邮箱:</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{old('email')}}"/>
                    </div>
                    <div class="mt-3">
                        <label for="password">密码:</label>
                        <input type="password" id="password" name="password" class="form-control" />
                    </div>
                    <div class="mt-3">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember"/>
                        <label for="remember">记住我</label>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">登录</button>
                    </div>
                </form>
                <hr />
                <small class="d-flex justify-content-center">
                    还没有注册?
                    <a href="{{route('users.create')}}">点击注册</a>
                    &nbsp;|&nbsp;
                    忘记密码了?
                    <a href="{{route('repassword.email.web')}}">找回密码</a>
                </small>
            </div>
        </div>
    </div>
@stop
