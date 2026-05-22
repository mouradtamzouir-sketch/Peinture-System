<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ===== GLOBAL ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:system-ui, Arial;
}

body{
    background:#f4f6fb;
    color:#111827;
}

/* ===== HEADER ===== */
.header{
    background:#111827;
    color:white;
    padding:18px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    font-size:18px;
}

.logout{
    background:#ef4444;
    color:white;
    padding:8px 12px;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
}

.logout:hover{
    transform:scale(1.05);
}

/* ===== CONTAINER ===== */
.container{
    padding:25px;
}

/* ===== GRID CARDS ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-top:15px;
}

/* CARD */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
    text-decoration:none;
    color:#111827;
}

.card:hover{
    transform:translateY(-5px);
    background:#f9fafb;
}

/* ICON */
.card .icon{
    font-size:30px;
    margin-bottom:10px;
}

/* TITLE */
.card h3{
    font-size:16px;
    margin-bottom:5px;
}

/* TEXT */
.card p{
    font-size:13px;
    color:#6b7280;
}

/* SECTION TITLE */
.section-title{
    margin-top:20px;
    font-size:18px;
}
    body {
        background-image: url('/images/painter2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }


</style>

</head>

<body>

<!-- HEADER -->
<div class="header">

    <h2>👤 Bonjour {{ auth()->user()->name }}</h2>

    <a href="/logout" class="logout">🚪 Logout</a>

</div>

<!-- CONTENT -->
<div class="container">

    <h3 class="section-title"></h3>

    <div class="grid">

        <!-- PROFILE -->
        <a href="/profile" class="card">
            <div class="icon">👤</div>
            <h3>Profile</h3>
            <p>Voir et modifier votre compte</p>
        </a>

        <!-- DEVIS -->
        <a href="{{ route('client.devis') }}" class="card">
            <div class="icon">🧾</div>
            <h3>Mes Devis</h3>
            <p>Suivi des devis demandés</p>
        </a>

        <!-- CREATE DEVIS -->
        <a href="/devis/create" class="card">
            <div class="icon">➕</div>
            <h3>Demander Devis</h3>
            <p>Créer une nouvelle demande</p>
        </a>

        <!-- CHAT -->
        <a href="/chat" class="card chat-card">
            <div class="icon">💬</div>
            <h3>Chat</h3>
            <p>Contactez directement l’administration</p>
        </a>

    </div>

</div>

</body>
</html>