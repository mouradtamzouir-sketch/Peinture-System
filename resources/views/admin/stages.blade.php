<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Stage Requests</title>

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#f4f6f9,#eef2ff);
    margin:0;
    padding:25px;
    color:#111827;
}

/* ===== TOP BAR ===== */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

h2{
    margin:0;
    font-size:26px;
    font-weight:800;
}

/* HOME BUTTON */
.home-btn{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:10px 16px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
    box-shadow:0 8px 20px rgba(59,130,246,0.25);
    transition:0.3s;
}

.home-btn:hover{
    transform:scale(1.05);
}

/* SEARCH */
.search{
    margin-bottom:15px;
    padding:12px 14px;
    width:320px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:0.3s;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.04);
}

.search:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,0.15);
}

/* TABLE WRAPPER */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

/* HEADER */
th{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:14px;
    text-align:left;
    font-size:14px;
}

/* ROW */
td{
    padding:14px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}

/* HOVER */
tr{
    transition:0.2s;
}

tr:hover{
    background:#f1f5ff;
    transform:scale(1.01);
}

/* CV BUTTON */
.cv-link{
    display:inline-block;
    padding:7px 12px;
    background:linear-gradient(135deg,#10b981,#059669);
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
    transition:0.3s;
}

.cv-link:hover{
    transform:scale(1.05);
}

/* RESPONSIVE */
@media(max-width:768px){

    .search{
        width:100%;
    }

    table{
        font-size:12px;
    }

}
    body {
        background-image: url('/images/test2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

</style>
</head>

<body>

<!-- TOP -->
<div class="topbar">
    <h2>📄 طلبات الستاج</h2>

    <a href="/admin" class="home-btn">🏠 Home</a>
</div>

<!-- SEARCH -->
<input type="text" id="search" class="search" placeholder="🔍 Search...">

<!-- TABLE -->
<table id="table">
    <thead>
        <tr>
            <th>الاسم</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>CV</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($requests as $r)
        <tr>
            <td>{{ $r->name }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ $r->phone }}</td>
            <td>{{ $r->message }}</td>

            <td>
                <a class="cv-link" href="{{ asset('storage/'.$r->cv) }}" target="_blank">
                    📄 Open CV
                </a>
            </td>

            <td>{{ $r->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
// 🔍 live search
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#table tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value)
        ? ""
        : "none";
    });
});
</script>

</body>
</html>