<h2>📋 Ajouter Travail</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/travaux/store">
    @csrf

    <input type="text" name="title" placeholder="Titre" required>
    <br><br>

    <textarea name="description" placeholder="Description"></textarea>
    <br><br>

    <button type="submit">Ajouter</button>
</form>

<br>

<a href="/client">⬅️ رجوع</a>