@extends('layouts.default')
@section('title',$title)

@section('content')
    <div class="offset-md-2 col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-center pt-3">
                <h5>{{$title}}</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach($fanings as $user)
                        @include('users._user')
                    @endforeach
                </div>
            </div>
            <div class="mt-3 px-3 d-flex justify-content-end">
                {!! $fanings->render() !!}
            </div>
        </div>
    </div>
@stop
