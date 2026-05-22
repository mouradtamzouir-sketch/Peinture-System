<!DOCTYPE html>
<html>
<head>
<title>Pending Users</title>

<style>

/* ================= GLOBAL ================= */
body{
    font-family:'Segoe UI', sans-serif;
    background:#f1f5f9;
    padding:25px;
}

/* TITLE */
h2{
    text-align:center;
    font-size:26px;
    margin-bottom:25px;
    color:#111827;
}

/* TABLE WRAPPER */
.table-container{
    width:90%;
    margin:auto;
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
    animation:fadeIn 0.5s ease;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

/* HEADER */
th{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:16px;
    font-size:14px;
}

/* ROW */
td{
    padding:16px;
    text-align:center;
    border-bottom:1px solid #f1f1f1;
    transition:0.3s;
}

tr:hover{
    background:#f9fafb;
}

/* ================= BUTTONS ================= */
.action-btn{
    padding:8px 12px;
    border-radius:10px;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
    display:inline-block;
}

/* APPROVE */
.approve{
    color:#10b981;
    border:2px solid #10b981;
}

.approve:hover{
    background:#10b981;
    color:white;
    transform:scale(1.05);
}

/* REJECT */
.reject{
    color:#ef4444;
    border:2px solid #ef4444;
}

.reject:hover{
    background:#ef4444;
    color:white;
    transform:scale(1.05);
}
    body {
        background-image: url('/images/painter1.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

/* ACTIVE CLICK ANIMATION */
.action-btn:active{
    transform:scale(0.95);
}

/* ================= MOBILE ================= */
@media(max-width:768px){
    .table-container{
        width:100%;
    }

    th,td{
        padding:10px;
        font-size:13px;
    }
}

/* ================= ANIMATION ================= */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

</style>

<script>
function confirmAction(msg){
    return confirm(msg);
}
</script>

</head>

<body>

<h2>👥 Pending Users</h2>

<div class="table-container">

<table>

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

@foreach($users as $user)

<tr>

    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>

    <td>

        <a href="{{ url('/users/approve/'.$user->id) }}"
           class="action-btn approve"
           onclick="return confirmAction('Approve this user?')">
            ✔ Approve
        </a>

        &nbsp;

        <a href="{{ url('/users/reject/'.$user->id) }}"
           class="action-btn reject"
           onclick="return confirmAction('Reject this user?')">
            ❌ Reject
        </a>

    </td>

</tr>

@endforeach

</table>

</div>

</body>
</html>