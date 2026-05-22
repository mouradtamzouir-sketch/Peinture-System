<!DOCTYPE html>
<html>
<head>
    <title>App</title>
</head>
<body>

<nav>
    <a href="/">Home</a> |
    <a href="/login">Login</a>
    <a href="/admin">Dashboard</a>

    <!-- 🔥 LOGOUT -->
    <form method="POST" action="/logout" style="display:inline;">
        @csrf
        <button type="submit" style="
            background:red;
            color:white;
            border:none;
            padding:6px 12px;
            border-radius:6px;
            cursor:pointer;
        ">
            Logout
        </button>
    </form>

</nav>

<hr>

@yield('content')

</body>
</html>