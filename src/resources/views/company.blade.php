<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>カンパニーページです</h2>

    <a href="/profile">プロフィール</a>

    <a href="{{ route('profile') }}">プロフィールルート</a>


    <a href="{{ route('admin.dashboard') }}">admin/dashboard</a>
    <a href="{{ route('admin.users') }}">admin/users</a>

</body>
</html>