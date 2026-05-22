<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f1f5f9;
            color:#111827;
        }

        /* ================= SIDEBAR ================= */

        .sidebar{
            position:fixed;
            top:0;
            left:0;
            width:260px;
            height:100vh;
            background:linear-gradient(180deg,#111827,#1f2937);
            padding:25px;
            color:white;
            overflow:auto;
        }

        .logo{
            font-size:28px;
            font-weight:bold;
            margin-bottom:40px;
            text-align:center;
        }

        .sidebar a{
            display:flex;
            align-items:center;
            gap:10px;
            padding:14px;
            margin-bottom:12px;
            border-radius:12px;
            color:white;
            text-decoration:none;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.1);
            transform:translateX(5px);
        }

        /* ================= MAIN ================= */

        .main{
            margin-left:260px;
            min-height:100vh;
        }

        /* ================= TOPBAR ================= */

        .topbar{
            background:white;
            padding:18px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 4px 20px rgba(0,0,0,0.05);
            position:sticky;
            top:0;
            z-index:99;
        }

        .topbar h2{
            font-size:24px;
        }

        .top-icons{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .icon-btn{
            width:45px;
            height:45px;
            border:none;
            border-radius:50%;
            background:#f3f4f6;
            cursor:pointer;
            font-size:18px;
            transition:0.3s;
        }

        .icon-btn:hover{
            background:#dbeafe;
            transform:scale(1.05);
        }

        /* ================= STATS ================= */

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            padding:30px;
        }

        .stat-card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
            transition:0.3s;
            position:relative;
            overflow:hidden;
        }

        .stat-card:hover{
            transform:translateY(-5px);
        }

        .stat-card::before{
            content:'';
            position:absolute;
            width:120px;
            height:120px;
            background:rgba(59,130,246,0.1);
            border-radius:50%;
            top:-40px;
            right:-40px;
        }

        .stat-card h3{
            color:#6b7280;
            margin-bottom:10px;
        }

        .stat-card h1{
            font-size:35px;
        }

        /* ================= MODULES ================= */

        .modules{
            padding:0 30px 30px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .module-card{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
            transition:0.3s;
            text-align:center;
        }

        .module-card:hover{
            transform:translateY(-5px);
        }

        .module-card .emoji{
            font-size:50px;
            margin-bottom:15px;
        }

        .module-card h3{
            margin-bottom:10px;
        }

        .module-card p{
            color:#6b7280;
            margin-bottom:20px;
        }

        .module-card a{
            display:inline-block;
            padding:12px 20px;
            border-radius:12px;
            background:linear-gradient(135deg,#3b82f6,#2563eb);
            color:white;
            text-decoration:none;
            font-weight:bold;
            transition:0.3s;
        }

        .module-card a:hover{
            transform:scale(1.05);
        }

        /* ================= NOTIFICATIONS ================= */

        .notifications{
            margin:0 30px 30px;
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .notifications h3{
            margin-bottom:20px;
        }

        .notif{
            padding:15px;
            border-radius:12px;
            background:#f9fafb;
            margin-bottom:10px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:900px){

            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main{
                margin-left:0;
            }

            .topbar{
                padding:15px;
            }

        }






        .flag-container{
    display:flex;
    justify-content:center;
    margin:20px 0;
}

    .flag-img{
        width:300px;
        height:200px;
        object-fit:cover;
        border-radius:10px;

        animation:flagWave 3s infinite ease-in-out;

        box-shadow:0 10px 25px rgba(0,0,0,0.2);
    }

    /* موجة حقيقية */
    @keyframes flagWave{
        0%{
            transform:perspective(600px) rotateY(0deg);
        }
        25%{
            transform:perspective(600px) rotateY(8deg);
        }
        50%{
            transform:perspective(600px) rotateY(0deg);
        }
        75%{
            transform:perspective(600px) rotateY(-8deg);
        }
        100%{
            transform:perspective(600px) rotateY(0deg);
        }
    }

    .flag-img{
        border-left:6px solid #111; /* عصا الدرابو */
    }
    .flag-img{
        filter:contrast(110%) saturate(110%);
    }
    body {
        background-image: url('/images/test2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }
    </style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        🎨 Peinture
    </div>

    <a href="/admin">
        📊 Dashboard
    </a>

    <a href="/users">
        👥 Pending Users
    </a>

    <a href="/admin/travaux">
        🛠 Travaux
    </a>

    <a href="/admin/peintures">
        🎨 Peintures
    </a>

    <a href="/commandes">
        🚚 Commandes
    </a>

    <a href="/admin/stages">
        📄 Stages
    </a>

    <a href="/admin/jobs">
        💼 Jobs
    </a>
    <!-- MENU -->
    <a href="/profile">👤 Profile</a>

    <a href="/settings">
        ⚙️ Settings
    </a>

    <a href="{{ url('/logout') }}">
        🚪 Logout
    </a>

    <div class="flag-container">
        <img src="{{ asset('images/test.jpg') }}" class="flag-img">
    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h2>
            👋 Bonjour Admin
        </h2>

    </div>

    <!-- STATS -->
<div class="stats">

    <div class="stat-card">
        <h3>💰 Total Prix</h3>
        <h1>{{ $totalPrix ?? 0 }} DH</h1>
    </div>

    <div class="stat-card">
        <h3>📄 Total Devis</h3>
        <h1>{{ $countDevis ?? 0 }}</h1>
    </div>

    <div class="stat-card">
        <h3>👑 Admins</h3>
        <h1>{{ $admins ?? 0 }}</h1>
    </div>

    <div class="stat-card">
        <h3>👥 Clients</h3>
        <h1>{{ $clients ?? 0 }}</h1>
    </div>

    <div class="stat-card">
        <h3>🛠 Ouvriers</h3>
        <h1>{{ $ouvriers ?? 0 }}</h1>
    </div>

</div>

<!-- MODULES -->
<div class="modules">

    <!-- CLIENTS -->
    <div class="module-card">

        <div class="emoji">👥</div>

        <h3>Gestion Clients</h3>

        <p>
        </p>

        <a href="{{ route('admin.clients') }}">
            Voir
        </a>

    </div>

    <!-- DEVIS -->
    <div class="module-card">

        <div class="emoji">📄</div>

        <h3>Gestion Devis</h3>

        <p>
        </p>

        <a href="{{ route('admin.devis') }}">Voir</a>

    </div>

    <!-- TRAVAUX -->
    <div class="module-card">

        <div class="emoji">🛠</div>

        <h3>Gestion Travaux</h3>

        <p>
        </p>

        <a href="/admin/travaux">
            Gérer
        </a>

    </div>

    <!-- PEINTURES -->
    <div class="module-card">

        <div class="emoji">🎨</div>

        <h3>Gestion Peintures</h3>

        <p>
        </p>

        <a href="/admin/peintures">
            Ajouter
        </a>

    </div>

    <!-- COMMANDES -->
    <div class="module-card">

        <div class="emoji">🚚</div>

        <h3>Gestion Commandes</h3>

        <p>
        </p>

        <a href="/commandes">
            Voir
        </a>

    </div>

    <!-- STAGES -->
    <div class="module-card">

        <div class="emoji">📄</div>

        <h3>Demandes Stage</h3>

        <p>
        </p>

        <a href="/admin/stages">
            Voir
        </a>

    </div>

    <!-- JOBS -->
    <div class="module-card">

        <div class="emoji">💼</div>

        <h3>Demandes Jobs</h3>

        <p>
        </p>

        <a href="/admin/jobs">
            Voir
        </a>

    </div>

<div class="module-card">

    <div class="emoji">💬</div>

    <h3>Chat Clients</h3>

    <p>
    </p>

    <a href="/chat">
        Ouvrir
    </a>

</div>
</div>
    <!-- NOTIFICATIONS -->
    <div class="notifications">

        <h3>
            🔔 Dernières Notifications
        </h3>

        @forelse($notifications ?? [] as $n)

            <div class="notif">
                🔔 {{ $n->title }}
            </div>

        @empty

            <div class="notif">
Aucune notification
            </div>

        @endforelse

    </div>

</div>

</body>
</html>