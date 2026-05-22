@extends('layouts.admin')
@section('content')
<div class="header">
    
    <h2 class="title-page">🎨 Gestion Peintures</h2>

    <div class="nav-actions">
        <a href="{{ url('/admin') }}" class="btn home">🏠 Home</a>
        <a href="/logout" class="btn logout">🚪 Logout</a>
    </div>
</div>

<!-- ➕ FORM -->
<div class="card">

    <h3>➕ Ajouter une peinture</h3>

    <form method="POST" action="/admin/peintures" enctype="multipart/form-data" class="form">
        @csrf

        <input type="text" name="name" placeholder="اسم الصباغة" required>
        <input type="file" name="image" required>

        <button type="submit">➕ Ajouter</button>
    </form>

</div>

<h3 class="section-title">📸 الصور الحالية</h3>

<!-- GRID -->
<div class="grid">

@foreach($peintures as $p)

<div class="paint-card">

    <img src="{{ asset('storage/'.$p->image) }}" onclick="openImage(this.src)">

    <div class="card-body">
        <p class="title">{{ $p->name }}</p>

        <div class="actions">

            <form method="POST" action="/admin/peintures/{{ $p->id }}">
                @csrf
                @method('DELETE')
                <button class="btn danger">🗑</button>
            </form>

            <form method="POST" action="/admin/peintures/{{ $p->id }}/update" enctype="multipart/form-data">
                @csrf
                <input type="file" name="image" class="small-input">
                <button class="btn success">✏️</button>
            </form>

        </div>
    </div>

</div>

@endforeach

</div>

<!-- 🔥 MODAL -->
<div id="imageModal" class="modal" onclick="closeImage()">
    <img id="modalImg">
</div>
<style>

/* ===== GLOBAL ===== */
body{
    font-family: system-ui, Arial;
    background: linear-gradient(135deg,#f4f6fb,#eef2ff);
    margin:0;
    padding:20px;
}
    body {
        background-image: url('/images/test2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

/* ===== HEADER ===== */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    padding:10px 0;
}

.title-page{
    font-size:28px;
    font-weight:800;
    color:#111827;
    letter-spacing:0.5px;
}

.nav-actions{
    display:flex;
    gap:10px;
}

/* ===== BUTTONS ===== */
.btn{
    padding:10px 14px;
    border-radius:12px;
    text-decoration:none;
    color:white;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 6px 15px rgba(0,0,0,0.08);
}

.home{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.logout{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.btn:hover{
    transform:scale(1.05);
}

/* ===== FORM CARD ===== */
.card{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    max-width:500px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-4px);
}

.card h3{
    margin-bottom:15px;
    color:#111827;
}

/* ===== FORM ===== */
.form{
    display:flex;
    flex-direction:column;
    gap:12px;
}

input{
    padding:12px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,0.15);
}

/* submit */
button{
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#10b981,#059669);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* ===== SECTION TITLE ===== */
.section-title{
    margin-top:30px;
    font-size:20px;
    font-weight:700;
    color:#111827;
}

/* ===== GRID ===== */
.grid{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:20px;
}

/* ===== CARD ===== */
.paint-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
}

.paint-card:hover{
    transform:translateY(-6px);
}

/* image zoom effect */
.paint-card img{
    width:100%;
    height:180px;
    object-fit:cover;
    cursor:pointer;
    transition:0.4s;
}

.paint-card:hover img{
    transform:scale(1.05);
}

/* body */
.card-body{
    padding:12px;
}

.title{
    font-weight:700;
    color:#111827;
    margin-bottom:10px;
}

/* ===== ACTIONS ===== */
.actions{
    display:flex;
    justify-content:space-between;
    gap:10px;
}

.btn.danger{
    background:linear-gradient(135deg,#ef4444,#dc2626);
    border:none;
}

.btn.success{
    background:linear-gradient(135deg,#10b981,#059669);
    border:none;
}

.small-input{
    width:100px;
    font-size:12px;
    border-radius:10px;
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.92);
    justify-content:center;
    align-items:center;
    z-index:999;
    backdrop-filter:blur(6px);
}

.modal img{
    max-width:90%;
    max-height:90%;
    border-radius:16px;
    animation:zoom 0.25s ease;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
}

@keyframes zoom{
    from{ transform:scale(0.6); opacity:0; }
    to{ transform:scale(1); opacity:1; }
}

/* ===== RESPONSIVE ===== */
@media(max-width:600px){

    .header{
        flex-direction:column;
        gap:10px;
        align-items:flex-start;
    }

    .card{
        max-width:100%;
    }

}

</style>

<script>

function openImage(src){
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeImage(){
    document.getElementById("imageModal").style.display = "none";
}

</script>