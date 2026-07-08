@extends('layouts.default')
@section('title','主页')
@section('content')
    @if(Auth::check())
        <div class="row" style="margin-top: 80px;">
            <aside class="col-md-4">
                @include('shared._user_show',['user'=>Auth::user()])
                @include('shared._total',['user'=>Auth::user()])
            </aside>
            <div class="col-md-8">
                @include('posts.create')
                <hr />
                <h5 class="text-info text-center">文章列表</h5>
                @include('users.user_posts')
            </div>
        </div>
    @else
        <div class="jumbotron p-3  rounded home-face">
            <h1>欢迎来到Laravel入门实战项目！</h1>
            <h6>Laravel是一套简洁、优雅的PHP Web开发框架(PHP Web Framework)。它可以从面条一样杂乱的代码中解脱出来；它可以构建网络APP，而且每行代码都可以简洁、富于表达力。</h6>
            <h6>从这里开始你的编程之旅</h6>
            <p class="mt-3"><a class="btn btn-lg btn-warning" href="{{route('users.create')}}" role="button">现在注册</a></p>
        </div>
    @endif

@stop
