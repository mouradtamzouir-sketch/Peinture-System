<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Devis;
use App\Models\Notification;
use App\Models\Travail;
use App\Models\Peinture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $totalPrix = Devis::sum('prix');
        $countDevis = Devis::count();

        $admins = User::where('role', 'admin')->count();
        $clients = User::where('role', 'client')->count();
        $ouvriers = User::where('role', 'ouvrier')->count();

        $notifications = Notification::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPrix',
            'countDevis',
            'admins',
            'clients',
            'ouvriers',
            'notifications'
        ));
    }

        // ✅ approve ouvrier
    public function approveOuvrier($id)
    {
        $user = User::findOrFail($id);

        $user->status = 'active';
        $user->save();

        Notification::create([
            'title' => '✅ Ouvrier Approved',
            'message' => $user->name . ' تم قبوله'
        ]);

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | PENDING USERS LIST
    |--------------------------------------------------------------------------
    */
    public function users()
    {
        $users = User::where('status', 'pending')
            ->whereIn('role', ['client', 'ouvrier']) // ✅ دابا بجوج
            ->latest()
            ->get();

        return view('admin.users', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE USER
    |--------------------------------------------------------------------------
    */
    public function approve($id)
    {
        $user = User::findOrFail($id);

        $user->status = 'active';
        $user->save();

        Notification::create([
            'title' => '✅ User Approved',
            'message' => $user->name . ' was approved'
        ]);

        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT USER
    |--------------------------------------------------------------------------
    */
    public function reject($id)
    {
        $user = User::findOrFail($id);

        Notification::create([
            'title' => '❌ User Rejected',
            'message' => $user->name . ' was rejected'
        ]);

        $user->delete();

        return back()->with('success', 'User rejected');
    }


    public function travaux()
    {
        $travaux = Travail::with(['devis.client', 'ouvrier'])->latest()->get();

        $ouvriers = User::where('role', 'ouvrier')
            ->where('status', 'active')
            ->get();

        return view('admin.travaux', compact('travaux', 'ouvriers'));
    }


    public function peintures()
    {
        $peintures = Peinture::all();
        return view('admin.peintures', compact('peintures'));
    }

    public function storePeinture(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'required|image'
        ]);

        $path = $request->file('image')->store('peintures', 'public');

        Peinture::create([
            'name' => $request->name,
            'image' => $path
        ]);

        return back()->with('success', 'Peinture ajoutée');
    }
    public function assign(Request $request, $id)
{
        $devis = Devis::findOrFail($id);

        $devis->ouvrier_id = $request->ouvrier_id;
        $devis->status = 'assigned';
        $devis->save();

        return back()->with('success', 'Devis assigned');
    }

    public function ouvrierDevis()
    {
        $devis = Devis::where('ouvrier_id', auth()->id())->get();

        return view('ouvrier.devis', compact('devis'));
    }
    public function updatePeinture(Request $request, $id)
{
        $peinture = Peinture::findOrFail($id);

        if ($request->hasFile('image')) {

            if ($peinture->image) {
                Storage::disk('public')->delete($peinture->image);
            }

            $path = $request->file('image')->store('peintures', 'public');
            $peinture->image = $path;
        }

        if ($request->name) {
            $peinture->name = $request->name;
        }

        $peinture->save();

        return back()->with('success', 'Peinture mise à jour');
    }
    public function deletePeinture($id)
    {
        $peinture = Peinture::findOrFail($id);

        // delete file from storage
        if ($peinture->image) {
            Storage::disk('public')->delete($peinture->image);
        }

        $peinture->delete();

        return back()->with('success', 'Peinture supprimée');
    }
    // public function updatePeinture(Request $request, $id)
    // {
    //     $peinture = Peinture::findOrFail($id);

    //     if ($request->hasFile('image')) {

    //         // delete old
    //         Storage::disk('public')->delete($peinture->image);

    //         // upload new
    //         $path = $request->file('image')->store('peintures', 'public');

    //         $peinture->image = $path;
    //     }

    //     if ($request->name) {
    //         $peinture->name = $request->name;
    //     }

    //     $peinture->save();

    //     return back()->with('success', 'Peinture mise à jour');
    // }
}