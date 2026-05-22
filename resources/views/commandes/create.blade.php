<h1>➕ Ajouter Commande</h1>

<form method="POST" action="{{ route('commandes.store') }}">
    @csrf

    <input name="client_name" placeholder="Client"><br>
    <input name="product" placeholder="Produit"><br>
    <input name="quantity" placeholder="Quantité"><br>
    <input name="price" placeholder="Prix"><br>
    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <button>Save</button>
</form>