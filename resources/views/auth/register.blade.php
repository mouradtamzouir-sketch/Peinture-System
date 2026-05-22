<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peinture System - Register</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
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

        /* overlay */
        body::before{
            content:'';
            position:absolute;
            inset:0;
            background:rgba(0,0,0,0.45);
            backdrop-filter:blur(4px);
        }

        .container{
            width:100%;
            max-width:1100px;
            display:grid;
            grid-template-columns:1fr 1fr;
            background:white;
            border-radius:25px;
            overflow:hidden;
            position:relative;
            z-index:2;
            box-shadow:0 20px 50px rgba(0,0,0,0.3);
            animation:fadeIn 1s ease;
        }

        /* LEFT */
        .left{
            background:linear-gradient(135deg,#3b82f6,#2563eb);
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:50px;
            text-align:center;
        }

        .left h1{
            font-size:48px;
            margin-bottom:20px;
        }

        .left p{
            font-size:18px;
            line-height:1.8;
            opacity:0.95;
        }

        /* RIGHT */
        .right{
            padding:50px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .right h2{
            font-size:35px;
            margin-bottom:10px;
            color:#111827;
        }

        .right p{
            color:#6b7280;
            margin-bottom:30px;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#374151;
        }

        .input-group input,
        .input-group select{
            width:100%;
            padding:15px;
            border-radius:12px;
            border:2px solid #e5e7eb;
            outline:none;
            transition:0.3s;
            font-size:15px;
        }

        .input-group input:focus,
        .input-group select:focus{
            border-color:#3b82f6;
            box-shadow:0 0 10px rgba(59,130,246,0.3);
        }

        .register-btn{
            width:100%;
            padding:15px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#3b82f6,#2563eb);
            color:white;
            font-size:18px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
        }

        .register-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 10px 20px rgba(59,130,246,0.4);
        }

        /* GOOGLE */
        .google-btn{
            width:100%;
            margin-top:15px;
            padding:14px;
            border-radius:12px;
            border:2px solid #e5e7eb;
            background:white;
            display:flex;
            justify-content:center;
            align-items:center;
            gap:10px;
            text-decoration:none;
            color:#111827;
            font-weight:bold;
            transition:0.3s;
        }

        .google-btn:hover{
            background:#f9fafb;
            transform:translateY(-2px);
        }

        .google-icon{
            width:22px;
            height:22px;
        }

        .footer{
            margin-top:25px;
            text-align:center;
            color:#6b7280;
        }

        .footer a{
            color:#2563eb;
            text-decoration:none;
            font-weight:bold;
        }

        .footer a:hover{
            text-decoration:underline;
        }

        /* animation */
        @keyframes fadeIn{

            from{
                opacity:0;
                transform:translateY(30px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }

        }

        /* responsive */
        @media(max-width:900px){

            .container{
                grid-template-columns:1fr;
                margin:20px;
            }

            .left{
                padding:40px 25px;
            }

            .left h1{
                font-size:35px;
            }

            .right{
                padding:35px 25px;
            }

        }
        .left {
    /* هنا ضفنا الصورة كخلفية مع طبقة لون أخضر شفافة */
    background: linear-gradient(135deg, rgba(60, 78, 168, 0.8), rgba(5, 150, 105, 0.8)), 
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

    <!-- LEFT -->
    <div class="left">

        <h1>🎨 Peinture System</h1>

        <p>
            سجل دابا وخدم معانا بسهولة <br>
            Client • Ouvrier • Admin
        </p>

    </div>

    <!-- RIGHT -->
    <div class="right">

        <h2>📝 Inscription</h2>


        <form method="POST" action="/register">
            @csrf

            <!-- NAME -->
            <div class="input-group">

                <label>Nom</label>

                <input type="text"
                       name="name"
                       placeholder="Votre nom"
                       required>

            </div>

            <!-- EMAIL -->
            <div class="input-group">

                <label>Email</label>

                <input type="email"
                       name="email"
                       placeholder="example@gmail.com"
                       required>

            </div>

            <!-- PHONE -->
            <div class="input-group">

                <label>Téléphone</label>

                <input type="text"
                       name="phone"
                       placeholder="+212..."
                >

            </div>

            <!-- PASSWORD -->
            <div class="input-group">

                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="********"
                       required>

            </div>

            <!-- ROLE -->
            <div class="input-group">

                <label>Choisir le rôle</label>

                <select name="role" required>

                    <option value="client">
                        👤 Client
                    </option>

                    <option value="ouvrier">
                        🛠️ Ouvrier
                    </option>

                </select>

            </div>

            <!-- BTN -->
            <button type="submit" class="register-btn">
                🚀 S'inscrire
            </button>

        </form>

        <!-- GOOGLE -->
        <a href="/auth/google" class="google-btn">

            <svg class="google-icon" viewBox="0 0 24 24">
                <path fill="#EA4335"
                d="M12 12v3.6h5.1c-.2 1.3-1.6 3.8-5.1 3.8-3.1 0-5.7-2.6-5.7-5.8s2.6-5.8 5.7-5.8c1.8 0 3 .8 3.7 1.5l2.5-2.4C16.8 5.6 14.6 4.7 12 4.7 7.6 4.7 4 8.3 4 12.7s3.6 8 8 8c8.3 0 8-7.3 8-8 0-.5-.1-.9-.1-1.3H12z"/>
            </svg>

            Continue with Google

        </a>

        <!-- FOOTER -->
        <div class="footer">


            <a href="/login">
                Login 
            </a>

        </div>

    </div>

</div>

</body>
</html>