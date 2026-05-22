@extends('layouts.admin')

@section('content')

<style>

/* ===== TITLE ===== */
.title{
    font-size:22px;
    margin-bottom:20px;
    color:#111827;
}

/* ===== GRID ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

/* ===== CARD ===== */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
    border:1px solid #f1f5f9;
}

.card:hover{
    transform:translateY(-5px);
}

/* TEXT */
.card p{
    margin:8px 0;
    color:#374151;
}

/* BADGE */
.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    color:white;
}

.pending{ background:#f59e0b; }
.done{ background:#10b981; }
.cancelled{ background:#ef4444; }

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:10px;
    padding:8px 12px;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    background:#3b82f6;
    color:white;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);
}

/* EMPTY */
.empty{
    text-align:center;
    color:#6b7280;
    margin-top:30px;
}

</style>

<h3 class="title">📦 Gestion Commandes</h3>

<p style="color:#6b7280;margin-bottom:20px;">
    Commandes fournisseurs
</p>

<div class="grid">

    <!-- EXEMPLE (إذا عندك $commandes دير loop) -->
    @forelse($commandes as $c)

    <div class="card">

        <p>🧾 Référence: <strong>#{{ $c->id }}</strong></p>

        <p>🏢 Fournisseur: {{ $c->supplier_name ?? '---' }}</p>

        <p>📦 Produit: {{ $c->product_name ?? '---' }}</p>

        <p>🔢 Quantité: {{ $c->quantity ?? 0 }}</p>

        <p>
            ⏳ Status:

            @if($c->status == 'pending')
                <span class="badge pending">En attente</span>
            @elseif($c->status == 'done')
                <span class="badge done">Terminé</span>
            @else
                <span class="badge cancelled">Annulé</span>
            @endif

        </p>

        <a href="/commandes/{{ $c->id }}" class="btn">
            Voir détails
        </a>

    </div>

    @empty

        <p class="empty">❌ Aucun commande disponible</p>

    @endforelse

</div>

@endsection