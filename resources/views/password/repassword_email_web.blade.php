@extends('layouts.default')
@section('title','重置密码')

@section('content')
    <div class="offset-md-2 col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-center pt-3">
                <h5>重置密码</h5>
            </div>
            <div class="card-body">
                @include('shared._errors')
                <form action="{{route('repassword.send.email')}}" method="POST">
                    @csrf
                    <div class="mt-3">
                        <label for="email">邮箱:</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{old('email')}}"/>
                    </div>

                    <div class="mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">发送到重置密码邮箱</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
