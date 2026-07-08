<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: darkcyan;margin-bottom: 20px;">
    <div class="container">
        <a class="navbar-brand" href="{{route('home')}}">Message Board</a>
        <ul class="navbar-nav justify-content-end">
            @if(Auth::check())
                <li class="nav-item d-none d-md-block">
                    <img src="{{Auth::user()->getAvatar()}}" alt="{{Auth::user()->name}}" width="40"
                         class="rounded border border-2 border-danger"
                    />
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item d-flex justify-content-center" href="{{ route('users.show', Auth::user()) }}">
                            <small>个人中心</small>
                        </a>
                        <a class="dropdown-item d-flex justify-content-center" href="{{route('users.edit',Auth::user()->id)}}">
                            <small>修改个资</small>
                        </a>
                        <a class="dropdown-item d-flex justify-content-center" href="{{route('users.index')}}">
                            <small>会员列表</small>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item d-flex justify-content-center" id="logout" href="#">
                            {{--          退出登录               --}}
                            <form action="{{route('logout')}}" method="POST">
                                {{csrf_field()}}
                                {{method_field('DELETE')}}
                                <button type="submit" class="btn btn-danger">退出登录</button>
                            </form>
                        </a>
                    </div>
                </li>
            @else
                <li class="nav-item" ><a class="nav-link" href="{{route('login')}}">登录</a></li>
            @endif

        </ul>
    </div>
</nav>
