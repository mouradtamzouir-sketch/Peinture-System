<h1>✏️ Edit Commande</h1>

<form method="POST" action="{{ route('commandes.update', $commande->id) }}">
    @csrf
    @method('PUT')

    <input name="client_name" value="{{ $commande->client_name }}"><br>
    <input name="product" value="{{ $commande->product }}"><br>
    <input name="quantity" value="{{ $commande->quantity }}"><br>
    <input name="price" value="{{ $commande->price }}"><br>

    <button>Update</button>
</form>