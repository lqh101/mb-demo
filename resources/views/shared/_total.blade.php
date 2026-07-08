<section class="d-flex justify-content-center text-secondary">
    <div class="px-2 d-flex flex-column text-center">
        <a class="text-decoration-none h6 text-info" href="{{route('users.fanings',$user->id)}}">
            {{count($user->fanings)}}
        </a>
        <small>关注</small>
    </div>
    <div class="px-2 d-flex flex-column text-center">
        <a class="text-decoration-none h6 text-info" href="{{route('users.fans',$user->id)}}">
            {{count($user->fans)}}
        </a>
        <small>粉丝</small>
    </div>
    <div class="px-2 d-flex flex-column text-center">
        <a class="text-decoration-none h6 text-info" href="{{route('users.show',$user->id)}}">
            {{count($user->posts)}}
        </a>
        <small>文章</small>
    </div>
</section>
