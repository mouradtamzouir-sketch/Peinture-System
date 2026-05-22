<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Travail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class TravailController extends Controller
{
    // 📋 عرض جميع travaux
    public function index()
        {
            $user = auth()->user();

            if ($user->role == 'ouvrier') {

                // 🛠️ غير travaux ديالو
                $travaux = Travail::with(['client','ouvrier'])
                    ->whereNotNull('ouvrier_id') // 🔥 مهم
                    ->where('ouvrier_id', $user->id)
                    ->latest()
                    ->get();

            } elseif ($user->role == 'client') {

                // 👤 غير ديالو
                $travaux = Travail::with(['client','ouvrier'])
                    ->where('client_id', $user->id)
                    ->latest()
                    ->get();

            } else {

                // 👨‍💼 admin
                $travaux = Travail::with(['client','ouvrier'])
                    ->latest()
                    ->get();
            }

            $ouvriers = User::where('role', 'ouvrier')->get();
            return view('travaux.index', compact('travaux', 'ouvriers'));
        }

    // ➕ صفحة الإضافة
    public function create()
    {
        return view('client.create-travail');
    }

    // 💾 تخزين travail (CLIENT)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'nullable|numeric',
            'description' => 'nullable',
            'ouvrier_id' => 'nullable|exists:users,id'
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('travaux', 'public');
        }
        Travail::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'surface' => $request->surface,
            'image' => $request->image,
            // 👤 client لي دار الطلب
            'client_id' => auth()->id(), // ✅ الصحيح

            // 🛠️ ouvrier
            'ouvrier_id' => $request->ouvrier_id,

            'status' => 'pending',
        ]);

        return redirect()->route('travaux.index')
            ->with('success', 'Travail ajouté');
    }

    // ✏️ edit
    public function edit($id)
    {
        $travail = Travail::findOrFail($id);
        return view('travaux.edit', compact('travail'));
    }

    // 🔄 update
    public function update(Request $request, $id)
    {
        $travail = Travail::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'price' => 'nullable|numeric',
            'description' => 'nullable',
        ]);

        $travail->update([
            'title' => $request->title,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('travaux.index')
            ->with('success', 'Travail modifié');
    }

    // ❌ delete
    public function destroy($id)
    {
        Travail::findOrFail($id)->delete();

        return redirect()->route('travaux.index')
            ->with('success', 'Travail supprimé');
    }

    // 👨‍💼 ADMIN → assign ouvrier
    public function assign($id, Request $request)
    {
        $request->validate([
            'ouvrier_id' => 'required|exists:users,id'
        ]);

        $travail = Travail::findOrFail($id);

        $travail->update([
            'ouvrier_id' => $request->ouvrier_id,
            'status' => 'assigned'
        ]);
        $travail->save();


        return back()->with('success', 'تم تعيين العمل');
    }

    // 🛠️ OUVRIER → يشوف غير ديالو
    public function myTravaux()
    {
        $travaux = Travail::with(['client','ouvrier'])
            ->where('ouvrier_id', auth()->id())
            ->latest()
            ->get();

        return view('ouvrier.travaux', compact('travaux'));
    }



        public function updateStatus(Request $request, $id)
    {
        $travail = Travail::with('devis')->findOrFail($id);

        if ($travail->ouvrier_id != auth()->id()) {
            return back()->with('error', 'غير مسموح');
        }

        $request->validate([
            'status' => 'required|in:pending,assigned,en_cours,done'
        ]);

        // 🛠️ update travail
        $travail->status = $request->status;
        $travail->save();

        // 🔥 IMPORTANT: update devis too
        if ($travail->devis) {
            $travail->devis->status = $request->status;
            $travail->devis->save();
        }

        return back()->with('success', 'Status updated');
    }
//     public function updateStatus(Request $request, $id)
// {
//         $travail = Travail::findOrFail($id);

//         // غير ouvrier لي تعين ليه يقدر يبدل
//         if ($travail->ouvrier_id != auth()->id()) {
//             return back()->with('error', 'غير مسموح');
//         }

//         $request->validate([
//             'status' => 'required|in:assigned,en_cours,done'
//         ]);

//         $travail->status = $request->status;
//         $travail->save();

//         // 🔥 مهم بزاف
//         if ($travail->devis) {
//             $travail->devis->status = $request->status;
//             $travail->devis->save();
//         }

//         return back()->with('success', 'تم تحديث الحالة');
//     }
}