@extends('layouts.ouvriers')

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
        text-align:center;
    }

    .grid{
        display:flex;
        flex-wrap:wrap;
        gap:22px;
        justify-content:center;
    }

    .card{
        width:48%;
        background:#fff;
        border-radius:18px;
        padding:18px;
        box-shadow:0 10px 25px rgba(0,0,0,0.06);
        transition:0.3s ease;
        overflow:hidden;
    }

    .card:hover{
        transform:translateY(-6px);
        box-shadow:0 15px 35px rgba(0,0,0,0.12);
    }

    .card h3{
        font-size:18px;
        margin-bottom:10px;
        color:#111827;
    }

    .card p{
        margin:6px 0;
        color:#374151;
        font-size:14px;
    }

    .img{
        width:100%;
        height:180px;
        object-fit:cover;
        border-radius:12px;
        margin-top:10px;
        transition:0.3s;
    }

    .card:hover .img{
        transform:scale(1.03);
    }

    .badge{
        padding:6px 12px;
        border-radius:999px;
        font-size:12px;
        color:#fff;
        display:inline-block;
        font-weight:600;
    }

    .pending{ background:#f59e0b; }
    .assigned{ background:#3b82f6; }
    .done{ background:#10b981; }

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
    }

    button{
        padding:10px 14px;
        border:none;
        background:#3b82f6;
        color:#fff;
        border-radius:10px;
        cursor:pointer;
        font-weight:bold;
        transition:0.3s;
    }

    button:hover{
        transform:scale(1.05);
    }

    @media(max-width:900px){
        .card{
            width:100%;
        }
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

<div class="container-box">

    <h2>🛠 Travaux ديالي</h2>

    <div class="grid">

    @foreach($travaux as $travail)

        <div class="card">

            <h3>🏠 {{ $travail->title }}</h3>

            <p>👤 Client: <strong>{{ $travail->devis->name ?? '---' }}</strong></p>

            <p>📞 Téléphone: <strong>{{ $travail->devis->phone ?? '---' }}</strong></p>

            <p>📏 Description: {{ $travail->description }}</p>

            {{-- IMAGE --}}
            @if($travail->devis && $travail->devis->image)
                <img src="{{ asset('storage/'.$travail->devis->image) }}" class="img">
            @endif

            <p>
                🛠 Status:
                <span class="badge {{ $travail->status }}">
                    {{ $travail->status }}
                </span>
            </p>

            <form method="POST" action="/travaux/{{ $travail->id }}/status" class="form">
                @csrf

                <select name="status">
                    <option value="assigned">🛠 assigned</option>
                    <option value="done">✅ done</option>
                </select>

                <button type="submit">✔ Update</button>
            </form>

            

        </div>

    @endforeach

    </div>

</div>

@endsection