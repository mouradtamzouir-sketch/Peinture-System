<!DOCTYPE html>
<html>
<head>
    <title>📄 Mes Travaux (Ouvrier)</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        /* CARD */
        .card {
            background: white;
            padding: 18px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .card p {
            margin: 8px 0;
            color: #444;
        }

        .card b {
            color: #222;
        }

        /* STATUS */
        .status {
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .pending {
            color: #f39c12;
        }

        .assigned {
            color: #2980b9;
        }

        .done {
            color: #27ae60;
        }

        /* FORM */
        select {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            background: #3498db;
            color: white;
            cursor: pointer;
            margin-left: 8px;
            transition: 0.3s;
        }

        button:hover {
            background: #217dbb;
        }
        
    </style>
</head>

<body>

<h2>📄 Mes Travaux (Ouvrier)</h2>

<div class="container">

@foreach($devis as $d)

<div class="card">

    <p><b>👤 Client:</b> {{ $d->client->name }}</p>

    <p><b>🏠 Type:</b> {{ $d->type_peinture }}</p>

    <p><b>📏 Surface:</b> {{ $d->surface }} m²</p>

    <p>
        <b>Status:</b>
        <span class="
            @if($d->status == 'pending') pending
            @elseif($d->status == 'assigned') assigned
            @elseif($d->status == 'done') done
            @endif
        ">
            @if($d->status == 'pending')
                ⏳ En attente
            @elseif($d->status == 'assigned')
                🛠 En cours
            @elseif($d->status == 'done')
                ✅ Terminé
            @endif
        </span>
    </p>

    <!-- 🔥 OUVRIER CONTROLE -->
    <form method="POST" action="/ouvrier/devis/{{ $d->id }}/status">
        @csrf

        <select name="status">
            <option value="assigned">🛠 En cours</option>
            <option value="done">✅ Terminé</option>
        </select>

        <button type="submit">✔️ Update</button>
    </form>

</div>

@endforeach

</div>

</body>
</html>