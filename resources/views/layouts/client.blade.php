<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Client Panel</title>

    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f5f6fa;
        }

        .navbar{
            background:#1e1e2f;
            color:#fff;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar .left{
            font-weight:bold;
        }

        .navbar .right a{
            color:#fff;
            text-decoration:none;
            margin-left:15px;
            padding:6px 10px;
            border-radius:6px;
            transition:0.2s;
        }

        .navbar .right a:hover{
            background:#333;
        }

        .container{
            padding:20px;
        }

        .badge{
            background:#28a745;
            padding:3px 8px;
            border-radius:6px;
            font-size:12px;
        }
    </style>
</head>

<body>

<div class="navbar">

    <div class="left">
        👤 مرحبا {{ auth()->user()->name }}
        <span class="badge">Client</span>
    </div>

    <div class="right">
        <a href="/client">📊 Dashboard</a>
        <a href="/profile">👤 Profile</a>
        <a href="/client/devis">🧾 Devis</a>
        <a href="/devis/create">➕ Demander Devis</a>

        <a href="/logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           🚪 Logout
        </a>
    </div>

</div>

<form id="logout-form" method="POST" action="/logout">
    @csrf
</form>

<div class="container">
    @yield('content')
</div>

</body>
</html>