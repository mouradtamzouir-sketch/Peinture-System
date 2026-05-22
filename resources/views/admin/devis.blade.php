@extends('layouts.admin')

@section('content')

<style>
    body{
        background: linear-gradient(135deg,#eef2f7,#e2e8f0);
    }

    .container-box{
        padding:25px;
    }

    h2{
        margin-bottom:25px;
        text-align:center;
        font-weight:bold;
        color:#111;
    }

    .grid{
        display:flex;
        flex-wrap:wrap;
        gap:20px;
    }

    .card{
        width:48%;
        background:#fff;
        border-radius:16px;
        padding:18px;
        box-shadow:0 10px 25px rgba(0,0,0,0.08);
        transition:0.3s;
        position:relative;
        overflow:hidden;
    }

    .card::before{
        content:'';
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:5px;
        background:linear-gradient(135deg,#10b981,#059669);
    }

    .card:hover{
        transform:translateY(-6px) scale(1.01);
    }

    .title{
        font-size:18px;
        font-weight:bold;
        margin-bottom:10px;
    }

    .info{
        margin:6px 0;
        color:#444;
    }

    .badge{
        display:inline-block;
        padding:6px 12px;
        border-radius:20px;
        font-size:12px;
        color:#fff;
        animation:fadeIn 0.5s ease;
    }

    .pending{ background:#f59e0b; }
    .approved{ background:#22c55e; }
    .rejected{ background:#ef4444; }

    .actions{
        margin-top:12px;
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:center;
    }

    select{
        padding:6px 10px;
        border-radius:8px;
        border:1px solid #ccc;
        transition:0.3s;
    }

    select:focus{
        border-color:#10b981;
        box-shadow:0 0 5px rgba(16,185,129,0.3);
    }

    button{
        padding:6px 12px;
        border:none;
        border-radius:8px;
        cursor:pointer;
        font-size:13px;
        font-weight:bold;
        background:linear-gradient(135deg,#10b981,#059669);
        color:#fff;
        transition:0.3s;
    }

    button:hover{
        transform:scale(1.05);
    }

    /* Animation */
    @keyframes fadeIn{
        from{opacity:0; transform:translateY(10px);}
        to{opacity:1; transform:translateY(0);}
    }

    /* Toast */
    .toast{
        position:fixed;
        top:20px;
        right:20px;
        background:#10b981;
        color:white;
        padding:12px 18px;
        border-radius:10px;
        box-shadow:0 10px 20px rgba(0,0,0,0.2);
        font-weight:bold;
        opacity:0;
        transform:translateY(-20px);
        transition:0.4s;
        z-index:999;
    }

    .toast.show{
        opacity:1;
        transform:translateY(0);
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

<div class="container-box">

    <h2>📊 Admin Devis</h2>

    <div class="grid">

        @foreach($devis as $d)

        <div class="card">

            <div class="info">
            <p>👤 Nom: {{ $d->name ?? $d->client->name ?? '---' }}</p>

            <p>📞 Téléphone: {{ $d->phone ?? '---' }}</p>            </div>

            <div class="info">
                🏠 <b>Type:</b> {{ $d->type_peinture }}
            </div>

            <div class="info">
                📏 <b>Surface:</b> {{ $d->surface }} m²
            </div>

            <div class="info">
                ⏳ <b>Status:</b>

                @if($d->status == 'pending')
                    <span class="badge pending">Pending</span>
                @elseif($d->status == 'approved')
                    <span class="badge approved">Approved</span>
                @elseif($d->status == 'rejected')
                    <span class="badge rejected">Rejected</span>
                @endif
            </div>

            <div class="actions">

                <form class="statusForm" method="POST" action="/admin/devis/{{ $d->id }}/status">
                    @csrf

                    <select name="status">
                        <option value="pending" {{ $d->status=='pending'?'selected':'' }}>Pending</option>
                        <option value="approved" {{ $d->status=='approved'?'selected':'' }}>Approved</option>
                        <option value="rejected" {{ $d->status=='rejected'?'selected':'' }}>Rejected</option>
                    </select>

                    <button type="submit">✔ Update</button>
                </form>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- Toast -->
<div id="toast" class="toast">✔ تم تحديث الحالة بنجاح</div>

<script>
    const forms = document.querySelectorAll('.statusForm');
    const toast = document.getElementById('toast');

    forms.forEach(form => {
        form.addEventListener('submit', function(){
            setTimeout(() => {
                toast.classList.add('show');

                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }, 300);
        });
    });
</script>

@endsection