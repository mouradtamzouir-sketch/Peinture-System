<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ============ GLOBAL ============ */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:system-ui, Arial;
}

body{
    background:#f4f6fb;
    display:flex;
    min-height:100vh;
}

/* ============ SIDEBAR ============ */
.sidebar{
    width:240px;
    background:#111827;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:20px;
    font-size:20px;
}

.sidebar a{
    display:block;
    padding:12px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1f2937;
    color:white;
    transform:translateX(5px);
}

/* ============ MAIN ============ */
.main{
    flex:1;
    padding:25px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h1{
    font-size:24px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

/* TITLE */
.card h3{
    margin-bottom:15px;
    font-size:16px;
}

/* TOGGLE */
.toggle{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
}

.switch{
    position:relative;
    width:45px;
    height:24px;
}

.switch input{
    display:none;
}

.slider{
    position:absolute;
    top:0;
    left:0;
    right:0;
    bottom:0;
    background:#ccc;
    border-radius:24px;
    cursor:pointer;
    transition:0.3s;
}

.slider:before{
    content:"";
    position:absolute;
    height:18px;
    width:18px;
    left:3px;
    bottom:3px;
    background:white;
    border-radius:50%;
    transition:0.3s;
}

input:checked + .slider{
    background:#3b82f6;
}

input:checked + .slider:before{
    transform:translateX(21px);
}

/* BUTTON */
.btn{
    margin-top:10px;
    padding:10px 15px;
    background:#3b82f6;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
    display:block;
    text-align:center;
    text-decoration:none;
}

.btn:hover{
    transform:scale(1.05);
}

/* DARK MODE */
body.dark{
    background:#0f172a;
    color:#e5e7eb;
}

body.dark .card{
    background:#1e293b;
    color:#e5e7eb;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

body.dark .sidebar{
    background:#0b1220;
}

body.dark .sidebar a:hover{
    background:#1e293b;
}

body.dark .slider{
    background:#334155;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>⚙️ Settings</h2>

    <a href="/admin">🏠 Dashboard</a>
    <a href="/profile">👤 Profile</a>
    <a href="/users">👥 Users</a>
    <a href="/logout">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h1>⚙️ Application Settings</h1>
    </div>

    <div class="grid">

        <!-- NOTIFICATIONS -->
        <div class="card">
            <h3>🔔 Notifications</h3>

            <div class="toggle">
                <span>Email Notifications</span>
                <label class="switch">
                    <input type="checkbox" checked>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="toggle">
                <span>SMS Notifications</span>
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <!-- LANGUAGE -->
        <div class="card">
            <h3 data-i18n="language_title">🌐 Language</h3>

            <select id="langSelect"
                style="width:100%;padding:10px;border-radius:10px;border:1px solid #ddd;">
                <option value="fr">Français</option>
                <option value="ar">العربية</option>
                <option value="en">English</option>
            </select>
        </div>

        <!-- DARK MODE -->
        <div class="card">
            <h3>🎨 Theme</h3>

            <div class="toggle">
                <span>Dark Mode</span>

                <label class="switch">
                    <input type="checkbox" id="darkToggle">
                    <span class="slider"></span>
                </label>
            </div>

            <p style="font-size:12px;color:#6b7280;margin-top:10px;">
                Active / désactive le mode sombre
            </p>
        </div>

        <!-- ACCOUNT (NEW REPLACEMENT) -->
        <div class="card">
            <h3>👤 Account</h3>

            <a href="/profile" class="btn">
                👤 Profile
            </a>

            <a href="/logout" class="btn" style="background: #4b0202">
                🚪 Logout
            </a>

            <p style="font-size:12px;color: #730000;margin-top:10px;">
                Gestion du compte utilisateur
            </p>
        </div>

    </div>

</div>

</body>
</html>

<script>
const toggle = document.getElementById('darkToggle');
const body = document.body;

// load saved mode
if(localStorage.getItem('darkMode') === 'true'){
    body.classList.add('dark');
    toggle.checked = true;
}

// toggle change
toggle.addEventListener('change', function(){

    if(this.checked){
        body.classList.add('dark');
        localStorage.setItem('darkMode', 'true');
    }else{
        body.classList.remove('dark');
        localStorage.setItem('darkMode', 'false');
    }

});
</script>