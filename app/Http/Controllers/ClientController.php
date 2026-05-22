<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Peinture;
use App\Models\Devis;
class ClientController extends Controller
{

    public function index()
    {
        $clients = User::where('role','client')->get();

        return view('admin.clients', compact('clients'));
    }

    public function create()
    {
        return view('client.create');
    }


public function store(Request $request)
    {
        // 🔥 1. VALIDATION (هنا تتحط)
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable',
            'password' => 'required|min:6',
        ]);

        // 🔥 2. INSERT DATA (هنا تتحط)
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'client',
            'password' => Hash::make($request->password),
        ]);

        // 🔥 3. REDIRECT + MESSAGE
        return redirect()->route('clients.index')
            ->with('success', 'تم إضافة المستخدم بنجاح');
    }


    public function edit($id)
    {
        $client = User::findOrFail($id);
        return view('client.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = User::findOrFail($id);

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return redirect('/clients');
    }

   public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/clients');
    }




    public function devis()
    {
        $peintures = Peinture::all();
        $devis = Devis::where('client_id', auth()->id())->get();

        return view('client.devis', compact('peintures', 'devis'));
    }
    }