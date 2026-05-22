<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ================= RESET ================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:system-ui, Arial;
}

body{
    background:linear-gradient(135deg,#eef2f7,#f8fafc);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* ================= CARD ================= */
.card{
    width:420px;
    background:white;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    padding:25px;
    animation:fadeIn 0.6s ease;
}

/* ================= TITLE ================= */
h2{
    text-align:center;
    margin-bottom:20px;
    font-size:22px;
}

/* ================= AVATAR ================= */
.avatar{
    display:flex;
    justify-content:center;
    margin-bottom:15px;
}

.avatar img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #e5e7eb;
    transition:0.3s;
}

.avatar img:hover{
    transform:scale(1.05);
}

/* ================= INPUTS ================= */
.section{
    margin-top:12px;
}

label{
    font-size:13px;
    color:#6b7280;
}

input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    outline:none;
    transition:0.3s;
    background:#f9fafb;
}

input:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 3px rgba(59,130,246,0.15);
    background:white;
}

/* ================= BUTTON ================= */
button{
    width:100%;
    padding:12px;
    margin-top:18px;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    border:none;
    border-radius:12px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
}

/* ================= ERROR STYLE ================= */
.error{
    font-size:12px;
    color:red;
    margin-top:5px;
}

/* ================= ANIMATION ================= */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* ================= RESPONSIVE ================= */
@media(max-width:500px){
    .card{
        width:100%;
        border-radius:15px;
    }
}
    body {
        background-image: url('/images/painter5.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

</style>
</head>

<body>

<div class="card">

    <h2>👤 Profile</h2>

    <!-- 🖼️ Avatar -->
    <div class="avatar">
        <img id="preview"
             src="{{ $user->photo ? asset('storage/'.$user->photo) : 'https://i.pravatar.cc/150' }}">
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- NAME -->
        <div class="section">
            <label>Name</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>

        <!-- EMAIL -->
        <div class="section">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
        </div>

        <!-- PHOTO -->
        <div class="section">
            <label>Photo</label>
            <input type="file" name="photo" id="photoInput" accept="image/*">
        </div>

        <!-- PASSWORD -->
        <div class="section">
            <label>New Password</label>
            <input type="password" name="password" id="password">
        </div>

        <!-- CONFIRM -->
        <div class="section">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" id="confirm">
            <div class="error" id="error"></div>
        </div>

        <button type="submit" onclick="return validateForm()">💾 Save</button>

    </form>

</div>

<script>

/* ================= IMAGE PREVIEW ================= */
document.getElementById('photoInput').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        document.getElementById('preview').src = URL.createObjectURL(file);
    }
});

/* ================= VALIDATION ================= */
function validateForm(){

    let pass = document.getElementById('password').value;
    let confirm = document.getElementById('confirm').value;
    let error = document.getElementById('error');

    if(pass !== confirm){
        error.innerText = "❌ Passwords do not match";
        return false;
    }

    error.innerText = "";
    return true;
}

</script>

</body>
</html>