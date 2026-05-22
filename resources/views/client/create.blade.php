<h1 class="title">➕ Ajouter Client</h1>

<style>
body{
    background:#f4f6fb;
    font-family:Arial;
}

.form-card{
    max-width:500px;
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
    background:linear-gradient(135deg,#10b981,#059669);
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

.error-box{
    background:#ffe5e5;
    color:#c0392b;
    padding:10px;
    border-radius:10px;
    margin-bottom:10px;
}

</style>

<div class="form-card">

<h1 class="title">➕ Ajouter Client</h1>

@if ($errors->any())
<div class="error-box">
    @foreach ($errors->all() as $error)
        <p>⚠️ {{ $error }}</p>
    @endforeach
</div>
@endif

<form id="clientForm" action="{{ route('clients.store') }}" method="POST">
    @csrf

    <input class="input" type="text" name="name" placeholder="👤 Nom">
    <input class="input" type="password" name="password" placeholder="🔒 Password">
    <input class="input" type="text" name="phone" placeholder="📞 Phone">
    <input class="input" type="email" name="email" placeholder="📧 Email">
    <input class="input" type="text" name="address" placeholder="🏠 Adresse">

    <button class="btn" type="submit">💾 Save Client</button>
</form>

</div>

<script>
document.getElementById("clientForm").addEventListener("submit", function(e){

    let inputs = document.querySelectorAll(".input");
    let valid = true;

    inputs.forEach(input => {
        if(input.value.trim() === ""){
            input.style.border = "2px solid red";
            valid = false;
        } else {
            input.style.border = "1px solid #ddd";
        }
    });

    if(!valid){
        e.preventDefault();
        alert("⚠️ عيط جميع الخانات");
    }

});
</script>