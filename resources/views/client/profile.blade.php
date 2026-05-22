@extends('layouts.client')

@section('content')

<style>
body{
    font-family: Arial;
    background:#f4f6fb;
}

.profile-container{
    max-width:500px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    text-align:center;
}

.profile-container h2{
    color:#2c3e50;
    margin-bottom:10px;
}

.profile-container p{
    color:#666;
    margin-bottom:20px;
}

/* avatar */
.avatar{
    width:100px;
    height:100px;
    border-radius:50%;
    overflow:hidden;
    margin:0 auto 15px;
    border:3px solid #4a90e2;
}

.avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* button style (if you add later) */
button{
    background:#4a90e2;
    color:#fff;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2f6fc2;
}
</style>

<div class="profile-container">

    <div class="avatar">
        <img src="https://i.pravatar.cc/150?img=12">
    </div>

    <h2>Mon Profil 👤</h2>

    <p>Modifier vos informations personnelles</p>

</div>

@endsection