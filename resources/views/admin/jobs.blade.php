<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طلبات العمل</title>

<style>

body{
    font-family: 'Segoe UI', sans-serif;
    background: #f1f5f9;
    margin:0;
    padding:25px;
}

/* HEADER */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

h2{
    margin:0;
    font-size:24px;
    color:#111827;
}

/* HOME BUTTON */
.home-btn{
    background: linear-gradient(135deg,#10b981,#059669);
    color:white;
    padding:10px 16px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
    box-shadow:0 10px 20px rgba(16,185,129,0.25);
    transition:0.3s;
}

.home-btn:hover{
    transform:translateY(-2px);
}

/* TABLE CONTAINER */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

/* HEAD */
th{
    background: linear-gradient(135deg,#10b981,#059669);
    color:white;
    padding:14px;
    font-size:14px;
}

/* ROWS */
td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #f1f1f1;
    font-size:14px;
}

tr:hover{
    background:#f9fafb;
    transition:0.3s;
}

/* CV */
.cv-link{
    display:inline-block;
    padding:6px 10px;
    background:#3b82f6;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-size:12px;
    transition:0.3s;
}

.cv-link:hover{
    transform:scale(1.05);
}

/* STATUS BADGES */
.pending, .accepted, .rejected{
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    color:white;
    font-weight:bold;
    display:inline-block;
}

.pending{ background:#f59e0b; }
.accepted{ background:#10b981; }
.rejected{ background:#ef4444; }

/* ACTION DROPDOWN */
.dropdown{
    position:relative;
    display:inline-block;
    margin-top:8px;
}

.dropbtn{
    background:white;
    border:2px solid #10b981;
    padding:6px 12px;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    color:#10b981;
    transition:0.3s;
}

.dropbtn:hover{
    background:#10b981;
    color:white;
}

.dropdown-content{
    display:none;
    position:absolute;
    background:white;
    min-width:140px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    border-radius:10px;
    overflow:hidden;
    z-index:10;
}

.dropdown:hover .dropdown-content{
    display:block;
}

.dropdown-content a{
    display:block;
    padding:10px;
    text-decoration:none;
    font-weight:bold;
    font-size:13px;
}

.accept{ color:#10b981; }
.reject{ color:#ef4444; }

.dropdown-content a:hover{
    background:#f3f4f6;
}

/* DELETE */
.delete-btn{
    display:block;
    margin-top:6px;
    background:#ef4444;
    color:white;
    padding:6px 10px;
    border-radius:8px;
    text-decoration:none;
    font-size:12px;
    transition:0.3s;
}

.delete-btn:hover{
    transform:scale(1.05);
}
body {
        background-image: url('/images/test3.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* مهم باش تبقى ثابتة */
        min-height: 100vh;
    }

</style>
</head>

<body>

<div class="top-bar">
    <h2>💼 طلبات العمل</h2>

    <a href="{{ url('/admin') }}" class="home-btn">
        🏠 Home
    </a>
</div>

<table>

<tr>
    <th>الاسم</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Job</th>
    <th>CV</th>
    <th>Status</th>
</tr>

@foreach($jobs as $j)
<tr>
    <td>{{ $j->name }}</td>
    <td>{{ $j->email }}</td>
    <td>{{ $j->phone }}</td>
    <td>{{ $j->job_title }}</td>

    <td>
        <a class="cv-link" href="{{ asset('storage/'.$j->cv) }}" target="_blank">
            📄 CV
        </a>
    </td>

    <td>

        <!-- STATUS -->
        <span class="{{ $j->status }}">
            {{ $j->status }}
        </span>

        <br>

        <!-- ACTIONS -->
        <div class="dropdown">
            <button class="dropbtn">⚙ Actions ▾</button>

            <div class="dropdown-content">
                <a class="accept" href="{{ url('/admin/jobs/accept/'.$j->id) }}">
                    ✔ Accept
                </a>

                <a class="reject" href="{{ url('/admin/jobs/reject/'.$j->id) }}">
                    ❌ Reject
                </a>
            </div>
        </div>

        <!-- DELETE -->
        <a href="{{ url('/admin/jobs/delete/'.$j->id) }}"
           onclick="return confirm('هل أنت متأكد من حذف هذا الطلب؟ 🗑️')"
           class="delete-btn">
            🗑 Delete
        </a>

    </td>
</tr>
@endforeach

</table>

</body>
</html>