<!DOCTYPE html>
<html>
<head>
    <title>Print Devis</title>

    <style>
        body {
            font-family: Arial;
            padding: 40px;
        }

        .box {
            border: 1px solid #000;
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }

        h2 {
            text-align: center;
        }

        .row {
            margin-bottom: 10px;
        }

        .print-btn {
            margin-top: 20px;
            text-align: center;
        }

        button {
            padding: 10px 20px;
            cursor: pointer;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="box">

    <h2>🧾 Devis #{{ $devis->id }}</h2>

    <div class="row">
        <strong>Client:</strong> {{ $devis->client->name ?? '---' }}
    </div>

    <div class="row">
        <strong>Titre:</strong> {{ $devis->titre }}
    </div>

    <div class="row">
        <strong>Prix:</strong> {{ $devis->prix }} DH
    </div>

    <div class="row">
        <strong>Description:</strong> {{ $devis->description ?? '-' }}
    </div>

    <div class="print-btn">
        <button onclick="window.print()">🖨️ Imprimer</button>
    </div>

</div>

</body>
</html>