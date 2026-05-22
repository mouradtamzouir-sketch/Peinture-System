@extends('layouts.client')

@section('content')

<style>
    h2{
        margin-bottom:15px;
    }

    .card{
        background:#fff;
        border:1px solid #e5e5e5;
        padding:15px;
        margin:12px 0;
        border-radius:12px;
        box-shadow:0 2px 6px rgba(0,0,0,0.06);
        transition:0.2s;
    }

    .card:hover{
        transform:translateY(-3px);
    }

    p{
        margin:6px 0;
    }

    a{
        text-decoration:none;
        color:#007bff;
        font-weight:bold;
        margin-right:10px;
    }

    a:hover{
        text-decoration:underline;
    }

    button{
        padding:6px 10px;
        border:none;
        border-radius:6px;
        background:#dc3545;
        color:#fff;
        cursor:pointer;
    }

    button:hover{
        background:#c82333;
    }

    .status{
        padding:4px 10px;
        border-radius:6px;
        font-size:13px;
        color:#fff;
        display:inline-block;
    }

    .pending{ background:#f0ad4e; }
    .approved{ background:#28a745; }
    .rejected{ background:#dc3545; }

    .empty{
        color:#888;
        text-align:center;
        margin-top:20px;
    }
        body {
        background-image: url('/images/painter3.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }
</style>

<h2>📄 Mes Devis</h2>

@foreach($devis as $d)

<div class="card">

    {{-- 👤 معلومات الزبون --}}
    <p>👤 Nom: <strong>{{ $d->name ?? '---' }}</strong></p>
    <p>📞 Téléphone: <strong>{{ $d->phone ?? '---' }}</strong></p>

    <p>🏠 Type: {{ $d->type_peinture }}</p>

    <p>📏 Surface: {{ $d->surface }} m²</p>

    <p>
        ⏳ Status:

        @if($d->status == 'pending')
            <span class="status pending">En attente</span>
        @elseif($d->status == 'approved')
            <span class="status approved">Accepté</span>
        @else
            <span class="status rejected">Refusé</span>
        @endif
    </p>

    {{-- actions --}}
    <a href="/devis/{{ $d->id }}/edit">✏️ Modifier</a>

    <form action="/devis/{{ $d->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">🗑 Supprimer</button>
    </form>

</div>

@endforeach

@if($devis->isEmpty())
    <p class="empty">❌ ما كاين حتى devis</p>
@endif

@endsection