<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StageRequest;

class StageRequestController extends Controller
{

    public function index()
    {
        $requests = StageRequest::latest()->get();

        return view('admin.stages', compact('requests'));
    }
    public function create()
    {
        return view('stage.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $cvPath = $request->file('cv')->store('cvs', 'public');

        StageRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'cv' => $cvPath,
        ]);

        return back()->with('success', 'تم إرسال الطلب بنجاح');
    }
}