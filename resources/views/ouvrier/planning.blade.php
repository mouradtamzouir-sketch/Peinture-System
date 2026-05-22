@extends('layouts.ouvriers')

@section('content')

<style>
    .box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        margin-top: 20px;
    }

    h2 {
        color: #1f2937;
    }

    .btn {
        display: inline-block;
        padding: 10px 15px;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        margin-top: 10px;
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

<h2>📅 Planning</h2>

<div class="box">
    <p>Votre calendrier de travail</p>

    <a href="/ouvrier/travaux" class="btn">Voir Travaux</a>
</div>

@endsection