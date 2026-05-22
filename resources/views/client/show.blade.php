@extends('layouts.admin')

@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
    }

    .container {
        max-width: 800px;
        margin: auto;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    .card p {
        margin: 10px 0;
        color: #444;
        font-size: 15px;
    }

    .card b {
        color: #222;
    }

    /* STATUS */
    .status {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .pending {
        color: #f39c12;
    }

    .assigned {
        color: #2980b9;
    }

    .done {
        color: #27ae60;
    }

    /* IMAGE */
    img {
        margin-top: 10px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    /* button */
    .btn {
        display: inline-block;
        padding: 8px 12px;
        background: #3498db;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 10px;
    }

    .btn:hover {
        background: #217dbb;
    }
</style>

<h2>📄 Détails Devis</h2>

<div class="container">

<div class="card">

    {{-- EXEMPLE DATA --}}
    <p><b>👤 Client:</b> Wafae Timz</p>

    <p><b>🏠 Type peinture:</b> Exterieur</p>

    <p><b>📏 Surface:</b> 333 m²</p>

    <p>
        <b>Status:</b>
        <span class="status pending">⏳ En attente</span>
    </p>

    <p><b>👷 Ouvrier:</b> Ahmed</p>

    <p><b>📍 Adresse:</b> Casablanca</p>

    {{-- IMAGE --}}
    <p><b>🖼 Image:</b></p>
    <img src="https://via.placeholder.com/200" width="200">

    {{-- ACTION --}}
    <a href="/admin/devis" class="btn">⬅ Retour</a>

</div>

</div>

@endsection