@foreach(['success','danger','info','warning'] as $msg)
    @if(session()->has($msg))
        <div class="alert alert-{{$msg}} text-center" role="alert">
           {{session()->get($msg)}}
        </div>
    @endif
@endforeach
