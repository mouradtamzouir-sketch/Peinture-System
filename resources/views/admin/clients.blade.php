@extends('layouts.admin')

@section('content')

<style>

body{
    background:#f1f5f9;
    font-family:Arial,sans-serif;
}

/* ================= HEADER ================= */

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
}

.page-header h2{
    font-size:30px;
    color:#111827;
}

/* ================= SEARCH ================= */

.search-box{
    position:relative;
}

.search-box input{
    width:280px;
    padding:14px 18px;
    border-radius:14px;
    border:2px solid #e5e7eb;
    outline:none;
    transition:0.3s;
    font-size:15px;
    background:white;
}

.search-box input:focus{
    border-color:#3b82f6;
    box-shadow:0 0 12px rgba(59,130,246,0.2);
}

/* ================= ADD BUTTON ================= */

.add-btn{
    background:linear-gradient(135deg,#10b981,#059669);
    color:white;
    padding:14px 18px;
    border-radius:14px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
    box-shadow:0 10px 20px rgba(16,185,129,0.2);
}

.add-btn:hover{
    transform:translateY(-3px);
}

/* ================= GRID ================= */

.clients-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
}

/* ================= CARD ================= */

.client-card{
    background:white;
    border-radius:22px;
    padding:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.client-card:hover{
    transform:translateY(-6px);
}

.client-card::before{
    content:'';
    position:absolute;
    width:140px;
    height:140px;
    background:rgba(59,130,246,0.07);
    border-radius:50%;
    top:-50px;
    right:-50px;
}

.avatar{
    width:70px;
    height:70px;
    border-radius:50%;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    font-size:28px;
    margin-bottom:20px;
    font-weight:bold;
}

.client-name{
    font-size:22px;
    font-weight:bold;
    color:#111827;
    margin-bottom:8px;
}

.client-info{
    color:#6b7280;
    margin-bottom:6px;
    font-size:15px;
}

/* ================= STATUS ================= */

.status{
    display:inline-block;
    padding:7px 12px;
    border-radius:12px;
    font-size:13px;
    font-weight:bold;
    margin-top:10px;
}

.pending{
    background:#fef3c7;
    color:#92400e;
}

.active{
    background:#dcfce7;
    color:#166534;
}

/* ================= ACTIONS ================= */

.actions{
    margin-top:20px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn{
    padding:10px 14px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:14px;
    font-weight:bold;
    transition:0.3s;
    text-decoration:none;
}

.edit{
    background:#3b82f6;
    color:white;
}

.edit:hover{
    background:#2563eb;
}

.delete{
    background:#ef4444;
    color:white;
}

.delete:hover{
    background:#dc2626;
}

.approve{
    background:#10b981;
    color:white;
}

.approve:hover{
    background:#059669;
}

/* ================= EMPTY ================= */

.empty{
    background:white;
    padding:40px;
    border-radius:20px;
    text-align:center;
    color:#6b7280;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

    .page-header{
        flex-direction:column;
        align-items:stretch;
    }

    .search-box input{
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

<!-- HEADER -->
<div class="page-header">

    <h2>
        👥 Gestion Clients
    </h2>

    <div class="search-box">
        <input type="text"
               id="search"
               placeholder="🔍 Rechercher client...">
    </div>

    <a href="/clients/create" class="add-btn">
        ➕ Ajouter Client
    </a>

</div>

<!-- GRID -->
<div class="clients-grid" id="clients">

@forelse($clients as $c)

<div class="client-card">

    <!-- avatar -->
    <div class="avatar">
        {{ strtoupper(substr($c->name,0,1)) }}
    </div>

    <!-- info -->
    <div class="client-name">
        {{ $c->name }}
    </div>

    <div class="client-info">
        📧 {{ $c->email }}
    </div>

    <div class="client-info">
        📞 {{ $c->phone ?? '-' }}
    </div>

    <div class="client-info">
        🆔 Role : {{ $c->role ?? 'client' }}
    </div>

    <!-- status -->
    @if($c->status == 'pending')

        <div class="status pending">
            ⏳ Pending
        </div>

    @else

        <div class="status active">
            ✅ Active
        </div>

    @endif

    <!-- actions -->
    <div class="actions">

        <a href="/clients/{{ $c->id }}/edit"
           class="btn edit">
            ✏️ Edit
        </a>

        @if($c->status == 'pending')

            <a href="/users/approve/{{ $c->id }}"
               class="btn approve">
                ✔ Approve
            </a>

        @endif

        <form method="POST"
              action="/clients/{{ $c->id }}"
              onsubmit="return confirm('Delete client ?')">

            @csrf
            @method('DELETE')

            <button class="btn delete">
                🗑 Delete
            </button>

        </form>

    </div>

</div>

@empty

<div class="empty">

    <h3>
        ❌ Aucun client trouvé
    </h3>

</div>

@endforelse

</div>

<!-- SEARCH -->
<script>

document.getElementById('search').addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    let cards = document.querySelectorAll('.client-card');

    cards.forEach(card => {

        let name = card.querySelector('.client-name')
                       .innerText
                       .toLowerCase();

        if(name.includes(value)){

            card.style.display = 'block';

        }else{

            card.style.display = 'none';

        }

    });

});

</script>

@endsection