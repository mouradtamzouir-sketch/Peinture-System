<?php

namespace App\Http\Controllers;

use App\Models\JobRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class JobRequestController extends Controller
{
    /*
    |-----------------------------------------
    | 📩 CREATE JOB REQUEST
    |-----------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'job_title' => 'required',
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        // upload CV
        $cvPath = $request->file('cv')->store('cvs', 'public');

        $job = JobRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'job_title' => $request->job_title,
            'message' => $request->message,
            'cv' => $cvPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'تم إرسال الطلب بنجاح');
    }

    /*
    |-----------------------------------------
    | 📄 ADMIN LIST
    |-----------------------------------------
    */
    public function index()
    {
        $jobs = JobRequest::latest()->get();

        return view('admin.jobs', compact('jobs'));
    }

    /*
    |-----------------------------------------
    | ✔ ACCEPT JOB
    |-----------------------------------------
    */
    public function accept($id)
    {
        $job = JobRequest::findOrFail($id);

        $job->status = 'accepted';
        $job->save();

        // 📧 EMAIL ACCEPT
        Mail::html('
        <div style="font-family:Arial,sans-serif;background:#f4f6f9;padding:30px">
            
            <div style="max-width:600px;margin:auto;background:white;border-radius:15px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.1)">
                
                <!-- HEADER -->
                <div style="background:linear-gradient(135deg,#10b981,#059669);padding:20px;text-align:center;color:white">
                    <h1 style="margin:0;">🎨 Peinture System</h1>
                </div>

                <!-- CONTENT -->
                <div style="padding:30px;text-align:center">
                    
                    <h2 style="color:#10b981;">🎉 تهانينا!</h2>
                    
                    <p style="font-size:16px;color:#333;">
                        تم قبول طلب العمل ديالك بنجاح 👏<br><br>
                        مرحباً بك في فريق <b>Peinture System</b>، نتمنّاو لك مسيرة موفقة معنا 💼
                    </p>

                    <!-- BUTTON -->
                    <a href="http://127.0.0.1:8000/login"
                    style="
                            display:inline-block;
                            margin-top:20px;
                            padding:12px 25px;
                            background:#10b981;
                            color:white;
                            text-decoration:none;
                            border-radius:8px;
                            font-weight:bold;
                            box-shadow:0 5px 15px rgba(16,185,129,0.3);
                    ">
                    🔐 الدخول للحساب
                    </a>

                </div>

                <!-- FOOTER -->
                <div style="background:#f9fafb;padding:15px;text-align:center;font-size:12px;color:#777">
                    © 2026 Peinture System - جميع الحقوق محفوظة
                </div>

            </div>

        </div>
        ', function ($message) use ($job) {
            $message->to($job->email)
                    ->subject('🎉 تم قبول طلبك - Peinture System');
        });

        return back()->with('success', 'تم قبول الطلب');
    }

    /*
    |-----------------------------------------
    | ❌ REJECT JOB
    |-----------------------------------------
    */
    public function reject($id)
    {
        $job = JobRequest::findOrFail($id);

        $job->status = 'rejected';
        $job->save();

        // 📧 EMAIL REJECT
        Mail::raw("
        نشكرك بزاف على اهتمامك بالانضمام إلى فريق Peinture System 🎨

        بعد مراجعة طلبك، نأسف لإخبارك أنه لم يتم اختيارك في هذه المرحلة.
        هذا القرار لا ينقص من قيمتك، ونتمنى لك التوفيق في فرص أخرى قريبة إن شاء الله 🤝

        تحياتنا،
        فريق Peinture System
        ", function ($message) use ($job) {
            $message->to($job->email)
                    ->subject('Résultat de votre candidature');
        });

        return back()->with('success', 'تم رفض الطلب');
    }

    public function destroy($id)
{
        $job = JobRequest::findOrFail($id);

        // حذف CV من storage (اختياري ولكن مهم)
        if ($job->cv && \Storage::disk('public')->exists($job->cv)) {
            \Storage::disk('public')->delete($job->cv);
        }

        $job->delete();

        return back()->with('success', 'تم حذف الطلب بنجاح 🗑️');
    }
}