@extends('layouts.ouvriers')

@section('content')

<style>
    h2 {
        margin-bottom: 5px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .btn {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 12px;
        background: #2563eb;
        color: white;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn:hover {
        background: #1d4ed8;
    }

    .badge {
        background: #22c55e;
        color: white;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 12px;
    }
    body {
        background-image: url('/images/painter.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }
</style>

<h2>Bienvenue ouvrier 👋</h2>

<p>Espace de gestion de vos travaux</p>

<div class="cards">

    <div class="card">
        <h3>📋 Travaux en cours <span class="badge">New</span></h3>
        <p>Voir les tâches assignées</p>
        <a href="/ouvrier/travaux" class="btn">Ouvrir</a>
    </div>

    <div class="card">
        <h3>📅 Planning</h3>
        <p>Votre calendrier de travail</p>
        <a href="{{ route('ouvrier.planning') }}" class="btn">Voir Planning</a>    </div>

    <div class="card">
        <h3>👤 Profil</h3>
        <p>Modifier vos informations</p>
        <a href="/profile" class="btn">Profil</a>
    </div>

</div>

@endsection