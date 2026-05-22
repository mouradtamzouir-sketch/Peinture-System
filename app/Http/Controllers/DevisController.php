<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\User;
use App\Models\Notification;
use App\Models\Peinture;
use App\Models\Travail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DevisController extends Controller
{
    /*
    |------------------------------------------------------------------
    | 📄 LIST DEVIS
    |------------------------------------------------------------------
    */
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $devis = Devis::with('client')->latest()->get();
        } else {
            $devis = Devis::where('client_id', $user->id)->latest()->get();
        }

        return view('devis.index', compact('devis'));
    }

    /*
    |------------------------------------------------------------------
    | ➕ CREATE FORM
    |------------------------------------------------------------------
    */
    public function create()
    {
        $peintures = Peinture::all();
        return view('devis.create', compact('peintures'));
    }

    /*
    |------------------------------------------------------------------
    | 💾 STORE (IMPORTANT FIXED)
    |------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'type_peinture' => 'required',
            'surface' => 'required|numeric',
        ]);

        // 🧾 CREATE DEVIS
        $devis = Devis::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'client_id' => auth()->id(),
            'titre' => $request->type_peinture, // ✅ مهم
            'type_peinture' => $request->type_peinture,
            'couleur' => $request->couleur,
            'surface' => $request->surface,
            'image' => $request->image,
            'custom_peinture' => $request->custom_peinture,
            'status' => 'pending',
        ]);

        // 🛠 CREATE TRAVAIL LINKED TO DEVIS
        Travail::create([
            'devis_id' => $devis->id,
            'client_id' => $devis->client_id,
            // 'client_id' => auth()->id(),
            'title' => $request->type_peinture,
            'description' => $request->custom_peinture,
            'status' => 'pending',
        ]);

        // 🔔 NOTIFICATION
        Notification::create([
            'title' => '📄 Devis جديد',
            'message' => 'تم إضافة devis رقم ' . $devis->id,
        ]);

        return redirect('/devis')->with('success', 'تم إرسال الطلب');
    }

    /*
    |------------------------------------------------------------------
    | ✏️ EDIT
    |------------------------------------------------------------------
    */
    public function edit($id)
    {
        $devis = Devis::findOrFail($id);
        $clients = User::where('role', 'client')->get();

        return view('devis.edit', compact('devis', 'clients'));
    }

    /*
    |------------------------------------------------------------------
    | 🔄 UPDATE
    |------------------------------------------------------------------
    */
    // public function update(Request $request, $id)
    // {
    //     $devis = Devis::findOrFail($id);

    //     $devis->update([
    //         'titre' => $request->type_peinture, // 🔥 هذا هو الحل

    //         'titre' => $request->titre,
    //         'prix' => $request->prix,
    //         'description' => $request->description,
    //         'type_peinture' => $request->type_peinture,

    //     ]);

    //     return redirect('/devis')->with('success', 'تم التحديث');
    // }
    public function update(Request $request, $id)
{
        $request->validate([
            'type_peinture' => 'required',
            'surface' => 'required|numeric',
        ]);

        $devis = Devis::findOrFail($id);

        $devis->update([
            'titre' => $request->type_peinture, // ✅ مهم
            'type_peinture' => $request->type_peinture,
            'surface' => $request->surface,
        ]);

        return redirect('/devis')->with('success', 'تم التحديث');
    }

    /*
    |------------------------------------------------------------------
    | ❌ DELETE
    |------------------------------------------------------------------
    */
    public function destroy($id)
    {
        Devis::findOrFail($id)->delete();
        return back()->with('success', 'تم الحذف');
    }

    /*
    |------------------------------------------------------------------
    | 👁 SHOW
    |------------------------------------------------------------------
    */
    public function show($id)
    {
        $devis = Devis::with('client')->findOrFail($id);

        if (auth()->user()->role !== 'admin' &&
            auth()->id() !== $devis->client_id) {
            abort(403);
        }

        return view('devis.show', compact('devis'));
    }

    /*
    |------------------------------------------------------------------
    | 👤 CLIENT DASHBOARD
    |------------------------------------------------------------------
    */
    public function clientDashboard()
    {
        $devis = Devis::where('client_id', auth()->id())->latest()->get();
        $peintures = Peinture::all();

        return view('client.dashboard', compact('devis', 'peintures'));
    }

    /*
    |------------------------------------------------------------------
    | 📄 PDF
    |------------------------------------------------------------------
    */
    public function pdf($id)
    {
        $devis = Devis::with('client')->findOrFail($id);

        $pdf = Pdf::loadView('devis.pdf', compact('devis'));

        return $pdf->download('devis_'.$devis->id.'.pdf');
    }

    /*
    |------------------------------------------------------------------
    | 🖨 PRINT
    |------------------------------------------------------------------
    */
    public function print($id)
    {
        $devis = Devis::with('client')->findOrFail($id);

        return view('devis.print', compact('devis'));
    }

    /*
    |------------------------------------------------------------------
    | ✅ APPROVE
    |------------------------------------------------------------------
    */
    public function approve($id)
    {
        $devis = Devis::findOrFail($id);

        $devis->status = 'approved';
        $devis->save();

        Notification::create([
            'title' => '✅ Devis accepté',
            'message' => 'Devis رقم ' . $devis->id . ' تم قبوله'
        ]);

        return back();
    }

    /*
    |------------------------------------------------------------------
    | ❌ REJECT
    |------------------------------------------------------------------
    */
    public function reject($id)
    {
        $devis = Devis::findOrFail($id);

        $devis->status = 'rejected';
        $devis->save();

        Notification::create([
            'title' => '❌ Devis مرفوض',
            'message' => 'Devis رقم ' . $devis->id . ' تم رفضه'
        ]);

        return back();
    }

    /*
    |------------------------------------------------------------------
    | 🔄 STATUS CHANGE
    |------------------------------------------------------------------
    */
    public function changeStatus(Request $request, $id)
    {
        $devis = Devis::findOrFail($id);

        $devis->status = $request->status;
        $devis->save();

        return back()->with('success', 'Status changé');
    }

        public function updateStatus(Request $request, $id)
    {

        // 🔒 غير Ouvrier مسموح
            if (auth()->user()->role !== 'ouvrier') {
                abort(403);
            }
            $devis = Devis::findOrFail($id);
            $devis->status = $request->status;
            $devis->save();

            return back()->with('success', 'Status updated');
    }

    public function ouvrierDevis()
    {
        $devis = Devis::where('ouvrier_id', auth()->id())->get();

        return view('ouvrier.devis', compact('devis'));
    }


    public function clientIndex()
    {
        $devis = Devis::where('client_id', auth()->id())
                    ->latest()
                    ->get();

        $peintures = Peinture::all();

        return view('client.devis', compact('devis', 'peintures'));
    }

    public function adminIndex()
{
        $devis = Devis::with('client')
                    ->latest()
                    ->get();

        return view('admin.devis', compact('devis'));
    }

    
}

