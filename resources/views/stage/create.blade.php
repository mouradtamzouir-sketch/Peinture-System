<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Demande de Stage</title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#eef2f7,#f8fafc);
    margin:0;
    padding:20px;
}

/* container */
.container{
    max-width:600px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* title */
h2{
    text-align:center;
    color:#1f2937;
}

/* inputs */
input, textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    margin-bottom:15px;
    border:1px solid #e5e7eb;
    border-radius:10px;
    outline:none;
    transition:0.2s;
}

input:focus, textarea:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 2px rgba(59,130,246,0.2);
}

/* button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
}

/* success */
.success{
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
}

/* back login button */
.back-login{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    padding:10px;
    border-radius:10px;
    background:#111827;
    color:white;
    transition:0.3s;
}

.back-login:hover{
    background:#000;
}

/* file */
.file-box{
    border:2px dashed #ccc;
    padding:12px;
    border-radius:10px;
    text-align:center;
    cursor:pointer;
    margin-bottom:15px;
}

.file-box:hover{
    border-color:#3b82f6;
}
    body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background-image:url('/images/test4.jpg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            position:relative;
            overflow:hidden;
        }

.container {
    /* هنا ضفنا الصورة كخلفية مع طبقة لون أخضر شفافة */
    background: linear-gradient(135deg, rgba(12, 52, 255, 0.8), rgba(0, 255, 174, 0.8)), 
                url('/images/test4.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 50px;
    text-align: center;
    position: relative; /* ضرورية إذا بغيتي تزيد عناصر فوقها */
}
</style>
</head>

<body>

<div class="container">

<h2>📄 طلب ستاج</h2>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<form method="POST" action="/stage" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="الاسم" required>

    <input type="email" name="email" placeholder="email" required>

    <input type="text" name="phone" placeholder="phone">

    <textarea name="message" placeholder="message"></textarea>

    <!-- FILE UPLOAD -->
    <div class="file-box" onclick="document.getElementById('cv').click()">
        📎 Clique pour ajouter CV
    </div>

    <input type="file" name="cv" id="cv" style="display:none" required>

    <button type="submit">📤 إرسال</button>
</form>

<!-- 🔙 BACK TO LOGIN -->
<a href="/login" class="back-login">🔙 Retour au Login</a>

</div>

<script>
// preview file name
document.getElementById("cv").addEventListener("change", function(){
    let fileName = this.files[0]?.name || "No file";
    document.querySelector(".file-box").innerText = "📎 " + fileName;
});
</script>

</body>
</html>