<h1>➕ Ajouter Travail</h1>

<form method="POST" action="{{ route('travaux.store') }}">
    @csrf

    <input name="title" placeholder="Titre"><br>
    <input name="price" placeholder="Prix"><br>
    <textarea name="description"></textarea><br>

    <button>Save</button>
</form>