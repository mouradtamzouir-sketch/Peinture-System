<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use Illuminate\Http\Request;

class OuvrierController extends Controller
{
    public function updateStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'ouvrier') {
            abort(403);
        }

        $devis = Devis::findOrFail($id);

        $devis->status = $request->status; // 🛠 assigned / done
        $devis->save(); // 🔥 مهم جداً

        return back()->with('success', 'Status updated');
    }
    
}