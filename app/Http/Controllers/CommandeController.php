<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Commande;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::all();
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        return view('commandes.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'client_name' => 'required',
        'product' => 'required',
        'quantity' => 'required|numeric',
        'price' => 'required|numeric',
    ]);

    Commande::create([
        'client_name' => $request->client_name,
        'product' => $request->product,
        'quantity' => $request->quantity,
        'price' => $request->price,
    ]);

    return redirect()->route('commandes.index');
}

    public function edit($id)
    {
        $commande = Commande::findOrFail($id);
        return view('commandes.edit', compact('commande'));
    }

    public function update(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);

        $commande->update($request->all());

        return redirect()->route('commandes.index');
    }

    public function destroy($id)
    {
        Commande::findOrFail($id)->delete();

        return redirect()->route('commandes.index');
    }
}