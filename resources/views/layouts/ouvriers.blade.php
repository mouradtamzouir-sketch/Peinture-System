<!DOCTYPE html>
<html>
<head>
    <title>Ouvrier Panel</title>

    <style>
        .btn {
            display:inline-block;
            padding:10px 15px;
            background:#2563eb;
            color:white;
            border-radius:8px;
            text-decoration:none;
        }

        .btn:hover {
            background:#1d4ed8;
        }
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        header {
            background: #1f2937;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 30px;
        }
    </style>
</head>

<body>

<header>
    <h2>👷 Espace Ouvrier</h2>

    <nav>
        <a href="/ouvrier">Dashboard</a>
        <a href="/ouvrier/travaux">Travaux</a>
        <a href="/ouvrier/planning">Planning</a>
        <a href="/profile">Profil</a>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>