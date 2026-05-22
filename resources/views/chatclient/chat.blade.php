<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>💬 Chat</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#eef2f7,#dbeafe);
}

/* BACK BUTTON */
.back{
    display:block;
    text-align:center;
    margin:15px;
    text-decoration:none;
    color:#007bff;
    font-weight:bold;
}

.back:hover{
    text-decoration:underline;
}

/* CHAT CONTAINER */
.chat-container{
    width:420px;
    margin:20px auto;
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    display:flex;
    flex-direction:column;
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#007bff,#0056d2);
    color:#fff;
    padding:18px;
    text-align:center;
    font-size:20px;
    font-weight:bold;
}

/* MESSAGES AREA */
.messages{
    height:450px;
    overflow-y:auto;
    padding:15px;
    background:#f1f5f9;
}

/* MESSAGE WRAPPERS */
.client-wrapper{
    display:flex;
    justify-content:flex-start;
    margin-bottom:12px;
}

.admin-wrapper{
    display:flex;
    justify-content:flex-end;
    margin-bottom:12px;
}

/* MESSAGE */
.msg{
    padding:12px 16px;
    border-radius:18px;
    max-width:70%;
    font-size:14px;
    line-height:1.5;
    word-wrap:break-word;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

/* CLIENT MESSAGE */
.client{
    background:#e5e7eb;
    color:#111;
    border-top-left-radius:5px;
}

/* ADMIN MESSAGE */
.admin{
    background:#007bff;
    color:#fff;
    border-top-right-radius:5px;
}

/* FORM */
.form{
    display:flex;
    border-top:1px solid #ddd;
    background:#fff;
}

/* INPUT */
.form input{
    flex:1;
    padding:14px;
    border:none;
    outline:none;
    font-size:14px;
}

/* BUTTON */
.form button{
    background:#007bff;
    color:#fff;
    border:none;
    width:70px;
    cursor:pointer;
    font-size:20px;
    transition:0.3s;
}

.form button:hover{
    background:#0056b3;
}

/* MOBILE */
@media(max-width:500px){

    .chat-container{
        width:95%;
        margin:10px auto;
    }

    .messages{
        height:70vh;
    }
}

</style>
</head>

<body>

<a href="/home" class="back">⬅ الرجوع للرئيسية</a>

<div class="chat-container">

    <!-- HEADER -->
    <div class="header">
        💬 Chat مع الإدارة
    </div>

    <!-- MESSAGES -->
    <div class="messages" id="chatBox">

        @foreach($messages as $m)

            <div class="{{ $m->sender == 'admin' ? 'admin-wrapper' : 'client-wrapper' }}">

                <div class="msg {{ $m->sender == 'client' ? 'client' : 'admin' }}">
                    {{ $m->message }}
                </div>

            </div>

        @endforeach

    </div>

<!-- CLIENT FORM -->
<form method="POST" action="/chat/send" class="form">
    @csrf

    <input
        type="text"
        name="message"
        placeholder="رسالة client"
        required
    >

    <button type="submit">
        Client
    </button>
</form>

<!-- ADMIN FORM -->
<form method="POST" action="/chat/reply" class="form">
    @csrf

    <input
        type="text"
        name="message"
        placeholder="رسالة admin"
        required
    >

    <button type="submit">
        Admin
    </button>
</form>

</div>

<script>

// AUTO SCROLL
let box = document.getElementById("chatBox");

function scrollBottom(){
    box.scrollTop = box.scrollHeight;
}

window.onload = scrollBottom;

</script>

</body>
</html>