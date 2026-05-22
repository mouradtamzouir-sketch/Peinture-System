<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        body{
            background:#f4f6fb;
            font-family: Arial;
        }

        h2{
            text-align:center;
            margin:20px 0;
            font-weight:bold;
            color:#2c3e50;
        }

        nav{
            background:white;
            padding:10px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 3px 10px rgba(0,0,0,0.05);
        }

        nav a{
            margin-right:10px;
            text-decoration:none;
            font-weight:bold;
            color:#333;
            transition:0.3s;
        }

        nav a:hover{
            color:#10b981;
        }

        .logout-btn{
            background:#ef4444;
            color:white;
            padding:6px 12px;
            border-radius:8px;
            border:none;
            cursor:pointer;
        }

        .logout-btn:hover{
            background:#dc2626;
        }
    </style>
</head>

<body>


<nav>
    <div>
        <a href="{{ url('/admin') }}">Dashboard</a>
        <a href="{{ route('admin.devis') }}">Devis</a>
        <a href="{{ url('/admin/jobs') }}">Jobs</a>
        <a href="{{ url('/admin/travaux') }}">Travaux</a>
        <a href="{{ url('/admin/peintures') }}">Peintures</a>


    </div>

    <form method="POST" action="/logout">
        @csrf
        <button class="logout-btn">Logout 🚪</button>
    </form>
</nav>

<hr>

<div class="container">
    @yield('content')
</div>

<!-- JS -->
<script>
    console.log("Admin dashboard loaded ✔");

    // تأثير بسيط على الروابط
    document.querySelectorAll("nav a").forEach(link => {
        link.addEventListener("mouseover", () => {
            link.style.transform = "scale(1.1)";
        });

        link.addEventListener("mouseout", () => {
            link.style.transform = "scale(1)";
        });
    });
</script>

</body>
</html>