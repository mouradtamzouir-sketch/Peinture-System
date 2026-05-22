<h2>🛠️ Gestion Travaux</h2>

@foreach($travaux as $t)

<div style="border:1px solid #ddd;padding:10px;margin:10px">

    <p>👤 Client:
        {{ $t->client->name ?? '❌ Aucun client' }}
    </p>

    <p>🏠 Type:
        {{ $t->title ?? '-' }}
    </p>

    <p>📏 Surface:
        {{ $t->price ?? '-' }} m²
    </p>

    <p>🛠 Status:
        @if($t->status == 'pending')
            ⏳ En attente
        @elseif($t->status == 'assigned')
            🛠 En cours
        @elseif($t->status == 'en_cours')
            🔧 En cours
        @elseif($t->status == 'done')
            ✅ Terminé
        @endif
    </p>

    <p>👷 Ouvrier:
        {{ $t->ouvrier->name ?? 'Non assigné' }}
    </p>

    {{-- 👨‍💼 ADMIN ONLY --}}
    @if(auth()->user()->role == 'admin')
    <form method="POST" action="/travaux/{{ $t->id }}/assign">
        @csrf

        <select name="ouvrier_id">
            @foreach($ouvriers as $o)
                <option value="{{ $o->id }}">{{ $o->name }}</option>
            @endforeach
        </select>

        <button>Assign</button>
    </form>
    @endif

</div>

@endforeach