<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>新注册账号激活</title>
</head>
<body>
    <h1>欢迎您注册本站的账号</h1>
    <p>
        <a href="{{route('account.active',$user->active_token)}}">
            {{route('account.active',$user->active_token)}}
        </a>
    </p>
    <p>
        如果不是本人操作，请自动忽视该邮件。
    </p>
</body>
</html>
