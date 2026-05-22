<h1 class="title">✏️ Edit Client</h1>

<style>
body{
    background:#f4f6fb;
    font-family:Arial;
}

.form-card{
    max-width:520px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    animation:fadeIn 0.5s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.title{
    text-align:center;
    color:#2c3e50;
    margin-bottom:15px;
}

.input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    transition:0.3s;
}

.input:focus{
    border-color:#4a90e2;
    box-shadow:0 0 8px rgba(74,144,226,0.3);
}

.btn{
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,#4a90e2,#2f6fc2);
    border:none;
    color:white;
    font-weight:bold;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.03);
}

.back-btn{
    display:block;
    text-align:center;
    margin-top:10px;
    text-decoration:none;
    color:#777;
    font-size:14px;
}

.back-btn:hover{
    color:#333;
}

</style>

<div class="form-card">

<h1 class="title">✏️ Edit Client</h1>

<form id="editForm" method="POST" action="/clients/{{ $client->id }}">
    @csrf
    @method('PUT')

    <input class="input" type="text" name="name" value="{{ $client->name }}" placeholder="👤 Name">
    <input class="input" type="text" name="phone" value="{{ $client->phone }}" placeholder="📞 Phone">
    <input class="input" type="text" name="email" value="{{ $client->email }}" placeholder="📧 Email">
    <input class="input" type="text" name="address" value="{{ $client->address }}" placeholder="🏠 Address">

    <button class="btn" type="submit">💾 Update Client</button>

</form>

<a href="/clients" class="back-btn">⬅ Retour</a>

</div>

<script>
document.getElementById("editForm").addEventListener("submit", function(){

    let inputs = document.querySelectorAll(".input");

    inputs.forEach(input => {
        input.style.border = "1px solid #ddd";
    });

});
</script>