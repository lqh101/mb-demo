<a href="{{route('users.show',$user->id)}}" class="d-flex justify-content-center">
    <img src="{{$user->getAvatar()}}" alt="{{$user->name}}" width="150" class="img-thumbnail">
</a>
<h3 class="d-flex justify-content-center py-3" >{{$user->name}}</h3>
