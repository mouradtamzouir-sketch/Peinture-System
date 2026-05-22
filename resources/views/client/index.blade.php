<h1>👥 Clients</h1>

<a href="/clients/create">➕ Ajouter Client</a>
@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif
<table border="1" cellpadding="10">
<tr>
    <th>Nom</th>
    <th>Phone</th>
    <th>Actions</th>
</tr>

@foreach($clients as $client)
<tr>
    <td>{{ $client->name }}</td>
    <td>{{ $client->phone }}</td>
    
        <td>
        <a href="{{ route('clients.edit', $client->id) }}">✏️ Edit</a>

        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">🗑 Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>
<a href="/client/travaux/create">
    ➕ Ajouter Travail
</a>