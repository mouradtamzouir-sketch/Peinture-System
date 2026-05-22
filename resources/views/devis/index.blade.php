<!DOCTYPE html>
<html>
<head>
    <title>Mes Devis</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* 📦 card */
        .card {
            background: white;
            border: none;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        /* 🏷 texts */
        .card p {
            margin: 8px 0;
            color: #444;
            font-size: 15px;
        }

        .card b {
            color: #222;
        }

        /* 🔵 status styles */
        .status-pending {
            color: #f39c12;
            font-weight: bold;
        }

        .status-assigned {
            color: #2980b9;
            font-weight: bold;
        }

        .status-done {
            color: #27ae60;
            font-weight: bold;
        }

        /* 🔘 buttons */
        a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            background: #3498db;
            color: white;
            font-size: 14px;
            margin-right: 10px;
            transition: 0.3s;
        }

        a:hover {
            background: #217dbb;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            background: #e74c3c;
            color: white;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        button:hover {
            background: #c0392b;
        }

        /* 📱 responsive */
        @media (max-width: 600px) {
            .card {
                padding: 15px;
            }

            a, button {
                display: block;
                margin-bottom: 8px;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<h2>📄 Mes Devis</h2>

@foreach($devis as $d)

<div class="card">

    <p><b>🏠 Type:</b> {{ $d->type_peinture }}</p>
    <p><b>📏 Surface:</b> {{ $d->surface }} m²</p>

    {{-- STATUS --}}
    <p>
        <b>Status:</b>

        <span class="
            @if($d->status == 'pending') status-pending
            @elseif($d->status == 'assigned') status-assigned
            @elseif($d->status == 'done') status-done
            @endif
        ">
            {{ $d->status }}
        </span>
    </p>

    <hr>

    {{-- ACTIONS --}}
    @if(auth()->id() == $d->client_id)

        <a href="/devis/{{ $d->id }}/edit">✏️ Modifier</a>

        <form method="POST" action="/devis/{{ $d->id }}" style="display:inline;">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Supprimer ce devis ?')">
                🗑 Supprimer
            </button>
        </form>

    @endif

</div>

@endforeach

</body>
</html>