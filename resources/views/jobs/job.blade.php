<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>طلب عمل</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#f4f6f9,#e2e8f0);
            margin:0;
            padding:20px;
        }

        .container{
            max-width:500px;
            margin:50px auto;
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-bottom:10px;
            border:1px solid #ddd;
            border-radius:8px;
            outline:none;
            transition:0.3s;
        }

        input:focus, textarea:focus{
            border-color:#10b981;
            box-shadow:0 0 5px rgba(16,185,129,0.3);
        }

        button{
            width:100%;
            padding:12px;
            background:linear-gradient(135deg,#10b981,#059669);
            color:white;
            border:none;
            border-radius:10px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            transform:scale(1.03);
        }
/* تعديل شريط العنوان والزر */
.top-bar {
    width: 100%;
    display: flex;
    justify-content: center; /* كيجيب "طلب عمل" في الوسط */
    align-items: center;
    margin-bottom: 25px;
    position: relative; /* ضروري باش الزر يتحرك وسط هاد الديف */
}

.login-btn {
    position: absolute;
    right: -10px; /* كيدفع الزر لليمين */
    top: -10px;   /* كيطلع الزر شوية لفوق */
    background: #1b1717;
    color: white;
    padding: 8px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.login-btn:hover {
    background: #000;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.3);
}

/* تعديل العنوان باش ما يزاحمش الزر */
.top-bar h2 {
    color: #1b1717; /* لون غامق باش يبان فوق الخلفية الشفافة */
    margin: 0;
    font-size: 24px;
}

        .login-btn:hover{
            background:#333;
        }

        .shake{
            animation: shake 0.3s;
        }

        @keyframes shake{
            0%{transform:translateX(0);}
            25%{transform:translateX(-5px);}
            50%{transform:translateX(5px);}
            75%{transform:translateX(-5px);}
            100%{transform:translateX(0);}
        }
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background-image:url('/images/test2.jpg');
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            position:relative;
            overflow:hidden;
        }
.container {
    /* هنا ضفنا الصورة كخلفية مع طبقة لون أخضر شفافة */
    background: linear-gradient(135deg, rgb(255, 255, 255), rgba(57, 237, 96, 0.4)), 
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

    <div class="top-bar">
        <h2>💼 طلب عمل</h2>
        @if(session('success'))
            <div id="successBox" style="
                background: #10b981;
                color: white;
                padding: 12px;
                border-radius: 10px;
                margin-bottom: 15px;
                text-align:center;
                font-weight:bold;
                box-shadow:0 5px 15px rgba(16,185,129,0.3);
            ">
                🎉 تم تسجيل طلبك بنجاح
            </div>
        @endif


        <!-- زر Login -->
        <a href="{{ url('/login') }}" class="login-btn">
                🔐 Login
        </a>
    </div>

    <form id="jobForm" method="POST" action="/job" enctype="multipart/form-data">
        @csrf

        <input type="text" name="name" placeholder="الاسم" required>
        <input type="email" name="email" placeholder="email" required>
        <input type="text" name="phone" placeholder="phone">
        <input type="text" name="job_title" placeholder="الوظيفة" required>

        <textarea name="message" placeholder="message"></textarea>

        <input type="file" name="cv" required>

        <button type="submit">📤 إرسال طلب العمل</button>
    </form>

</div>

<!-- JS -->
<script>
    const form = document.getElementById("jobForm");

    form.addEventListener("submit", function(e){
        const inputs = form.querySelectorAll("input[required], textarea[required]");
        let valid = true;

        inputs.forEach(input => {
            if(!input.value){
                valid = false;
                input.classList.add("shake");
                setTimeout(() => input.classList.remove("shake"), 300);
            }
        });

        if(!valid){
            e.preventDefault();
            alert("⚠️ كاينين خانات فارغين");
        }
    });
</script>
        <script>
            setTimeout(() => {
                const box = document.getElementById("successBox");
                if(box){
                    box.style.transition = "0.5s";
                    box.style.opacity = "0";
                    setTimeout(() => box.remove(), 500);
                }
            }, 3000);
        </script>
</body>
</html>