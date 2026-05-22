<!DOCTYPE html>
<html>
<head>
    <title>✏️ Modifier Devis</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .box {
            width: 400px;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px 0;
            border: 2px solid #ddd;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 6px rgba(52,152,219,0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #3498db;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #217dbb;
            transform: scale(1.02);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
            font-weight: bold;
        }

        .back:hover {
            color: #000;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>✏️ Modifier Devis</h2>

    <form method="POST" action="/devis/{{ $devis->id }}">
        @csrf
        @method('PUT')

        <label>🏠 Type peinture:</label>
        <input type="text" name="type_peinture" value="{{ $devis->type_peinture }}">

        <label>📏 Surface:</label>
        <input type="number" name="surface" value="{{ $devis->surface }}">

        <button type="submit">💾 Enregistrer</button>
    </form>

    <a class="back" href="/devis">⬅️ Retour</a>

</div>

</body>
</html>