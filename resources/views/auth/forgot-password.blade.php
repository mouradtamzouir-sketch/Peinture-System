<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
</head>
<body>

<h2>Mot de passe oublié</h2>

<p>Entrer ton email pour recevoir le lien de réinitialisation</p>

@if(session('status'))
    <p style="color:green">{{ session('status') }}</p>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <button type="submit">Envoyer lien</button>
</form>

<br>
<a href="{{ route('login') }}">Retour login</a>

</body>
</html>