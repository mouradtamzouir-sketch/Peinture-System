@extends('layouts.admin')

@section('content')

<style>
    .container-box{
        padding:25px;
        background:#f6f8fc;
        min-height:100vh;
    }
    

    h2{
        margin-bottom:25px;
        font-size:26px;
        color:#111827;
    }

    /* GRID */
    .grid{
        display:flex;
        flex-wrap:wrap;
        gap:22px;
        justify-content:center;
    }

    /* CARD */
    .card{
        width:48%;
        background:#fff;
        border:none;
        border-radius:18px;
        padding:18px;
        box-shadow:0 10px 25px rgba(0,0,0,0.06);
        transition:0.3s ease;
        position:relative;
        overflow:hidden;
    }

    .card:hover{
        transform:translateY(-6px);
        box-shadow:0 15px 35px rgba(0,0,0,0.12);
    }

    /* soft animation glow */
    .card::before{
        content:"";
        position:absolute;
        top:-50px;
        right:-50px;
        width:120px;
        height:120px;
        background:rgba(59,130,246,0.08);
        border-radius:50%;
    }

    .card h5{
        margin-bottom:10px;
        font-size:16px;
        color:#111827;
    }

    .card p{
        margin:6px 0;
        color:#374151;
        font-size:14px;
    }

    .img{
        max-height:160px;
        border-radius:12px;
        margin-top:10px;
        width:100%;
        object-fit:cover;
        transition:0.3s;
    }

    .card:hover .img{
        transform:scale(1.03);
    }

    /* BADGES */
    .badge{
        padding:6px 12px;
        border-radius:999px;
        font-size:12px;
        color:#fff;
        display:inline-block;
        font-weight:600;
    }

    .warning{ background:#f59e0b; }
    .primary{ background:#3b82f6; }
    .success{ background:#10b981; }

    /* FORM */
    .form{
        display:flex;
        gap:10px;
        margin-top:12px;
        align-items:center;
    }

    select{
        flex:1;
        padding:10px;
        border-radius:10px;
        border:1px solid #e5e7eb;
        outline:none;
        transition:0.3s;
    }

    select:focus{
        border-color:#3b82f6;
        box-shadow:0 0 0 3px rgba(59,130,246,0.15);
    }

    button{
        padding:10px 14px;
        border:none;
        background:linear-gradient(135deg,#10b981,#059669);
        color:#fff;
        border-radius:10px;
        cursor:pointer;
        font-weight:bold;
        transition:0.3s;
    }

    button:hover{
        transform:scale(1.05);
    }
        body {
        background-image: url('/images/painter1.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

    /* RESPONSIVE */
    @media(max-width:900px){
        .card{
            width:100%;
        }
    }

</style>

<div class="container-box">

    <h2>🛠️ Gestion Travaux</h2>

    <div class="grid">

        @foreach($travaux as $t)

        <div class="card">

            <h5>
                <p>👤 client: <strong>{{ $t->devis->name ?? $t->devis->client->name ?? '---' }}</strong></p>
                <p>📞 Téléphone: <strong>{{ $t->devis->phone ?? '---' }}</strong></p>
            </h5>

            <p>🏠 <b>Type:</b> {{ $t->devis->type_peinture ?? '-' }}</p>

            <p>📏 <b>Surface:</b> {{ $t->devis->surface ?? '-' }} m²</p>

            <div>
                <b>Image:</b><br>

                @if($t->devis && $t->devis->image)
                    <img src="{{ asset('storage/'.$t->devis->image) }}" class="img">
                @else
                    <span style="color:#888;">No image</span>
                @endif
            </div>

            <p>
                🛠 <b>Status:</b>

                @if($t->status == 'pending')
                    <span class="badge warning">⏳ En attente</span>
                @elseif($t->status == 'assigned')
                    <span class="badge primary">🛠 En cours</span>
                @elseif($t->status == 'done')
                    <span class="badge success">✅ Terminé</span>
                @endif
            </p>

            <p>
                👷 <b>Ouvrier:</b>
                {{ $t->ouvrier->name ?? 'Non assigné' }}
            </p>

            <hr>

            <form method="POST" action="/travaux/{{ $t->id }}/assign" class="form">
                @csrf

                <select name="ouvrier_id">
                    <option disabled selected>Choisir ouvrier</option>

                    @foreach($ouvriers as $o)
                        <option value="{{ $o->id }}">{{ $o->name }}</option>
                    @endforeach
                </select>

                <button>Assign</button>
            </form>

        </div>

        @endforeach

    </div>

</div>

@endsection