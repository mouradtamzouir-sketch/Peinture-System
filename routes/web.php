 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TravailController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\OuvrierController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\StageRequestController;
use App\Http\Controllers\JobRequestController;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| 🔐 AUTH
|--------------------------------------------------------------------------
*/


Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);



Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/users', [AdminController::class, 'users'])->name('users.list');
    Route::get('/users/approve/{id}', [AdminController::class, 'approve'])->name('users.approve');
    Route::get('/users/reject/{id}', [AdminController::class, 'reject'])->name('users.reject');

});

/*
|--------------------------------------------------------------------------
| PROTECTED MODULES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Clients
    Route::resource('clients', ClientController::class);
    // client
    Route::post('/travaux/store', [TravailController::class, 'store']);

        // admin assign
    Route::post('/travaux/{id}/assign', [TravailController::class, 'assign']);

        // ouvrier dashboard

        // update status (ouvrier)
    Route::post('/travaux/{id}/status', [TravailController::class, 'updateStatus']);
    // Devis
    Route::resource('devis', DevisController::class);


    // Commandes
    Route::resource('commandes', CommandeController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| OTHER DASHBOARDS
|--------------------------------------------------------------------------
*/

Route::get('/client', [DevisController::class, 'clientDashboard'])
    ->middleware('auth');

Route::get('/ouvrier', function () {
    return view('ouvrier.dashboard');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| SETTINGS (optional page)
|--------------------------------------------------------------------------
*/

Route::get('/settings', function () {
    return view('settings.index');
})->middleware('auth');



Route::get('/devis/{id}/print', [DevisController::class, 'print'])
    ->name('devis.print');

    

// page verify
Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

// verify link
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/login')->with('success', 'Email verified');
})->middleware(['auth', 'signed'])->name('verification.verify');

/*
|--------------------------------------------------------------------------
| 🔵 GOOGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);



Route::get('/choose-role', function () {
    return view('auth.choose-role');
});

Route::post('/google/register', [AuthController::class, 'googleRegister']);

Route::get('/admin/approve-ouvrier/{id}', [AdminController::class, 'approveOuvrier']);





// 👤 client
Route::post('/travaux/store', [TravailController::class, 'store'])->middleware('auth');

// 👨‍💼 admin
Route::post('/travaux/assign/{id}', [TravailController::class, 'assign'])->middleware('auth');

Route::get('/admin/travaux', [AdminController::class, 'travaux']);

// 🛠️ ouvrier
// page create
Route::get('/client/travaux/create', [TravailController::class, 'create']);

// store

Route::post('/travaux/store', [TravailController::class, 'store'])->name('travaux.store');
Route::post('/travaux/{id}/assign', [TravailController::class, 'assign']);



Route::post('/travaux/{id}/status', [TravailController::class, 'updateStatus']);


Route::post('/devis', [DevisController::class, 'store'])->middleware('auth');


Route::get('/admin/peintures', [AdminController::class, 'peintures']);
Route::post('/admin/peintures', [AdminController::class, 'storePeinture']);


Route::get('/devis/create', [DevisController::class, 'create'])->middleware('auth');



/*
|--------------------------------------------------------------------------
| 🔒 PROTECTED (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |---------------- ADMIN ----------------|
    */

    Route::get('/admin', [AdminController::class, 'index']);

    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/users/approve/{id}', [AdminController::class, 'approve']);
    Route::get('/users/reject/{id}', [AdminController::class, 'reject']);

    /*
    |---------------- CLIENTS ----------------|
    */

    Route::resource('clients', ClientController::class);

    /*
    |---------------- COMMANDES ----------------|
    */

    Route::resource('commandes', CommandeController::class);


    /*
    |---------------- TRAVAUX ----------------|
    */


    Route::post('/travaux/{id}/assign', [TravailController::class, 'assign']);
    Route::get('/ouvrier/travaux', [TravailController::class, 'myTravaux']);

    /*
    |---------------- DEVIS ----------------|
    */

    Route::get('/devis', [DevisController::class, 'index']);
    Route::get('/devis/create', [DevisController::class, 'create']);
    Route::post('/devis', [DevisController::class, 'store']);
    Route::get('/devis/{id}', [DevisController::class, 'show']);
    Route::get('/devis/{id}/print', [DevisController::class, 'print']);

    // ADMIN CONTROL
    Route::post('/admin/devis/{id}/status', [DevisController::class, 'changeStatus']);
    Route::get('/admin/devis/{id}/approve', [DevisController::class, 'approve']);
    Route::get('/admin/devis/{id}/reject', [DevisController::class, 'reject']);

    /*
    |---------------- PEINTURES ----------------|
    */

    Route::get('/admin/peintures', [AdminController::class, 'peintures']);
    Route::post('/admin/peintures', [AdminController::class, 'storePeinture']);

    /*
    |---------------- DASHBOARDS ----------------|
    */

    Route::get('/client', [DevisController::class, 'clientDashboard']);

    Route::get('/ouvrier', function () {
        return view('ouvrier.dashboard');
    });

});



//                       الجديد



Route::get('/admin/devis', [DevisController::class, 'index'])->middleware('auth');

// admin sees devis
Route::get('/admin/devis', [DevisController::class, 'index']);

// assign devis to ouvrier
Route::post('/admin/devis/{id}/assign', [DevisController::class, 'assign']);

// ouvrier dashboard
Route::get('/ouvrier/devis', [DevisController::class, 'ouvrierDevis']);



Route::post('/ouvrier/devis/{id}/status', [DevisController::class, 'updateStatus']);




Route::middleware(['auth'])->group(function () {

    Route::get('/ouvrier/devis', [DevisController::class, 'ouvrierDevis']);
    Route::post('/ouvrier/devis/{id}/status', [DevisController::class, 'updateStatus']);
});



Route::delete('/admin/peintures/{id}', [AdminController::class, 'deletePeinture']);
Route::post('/admin/peintures/{id}/update', [AdminController::class, 'updatePeinture']);


Route::get('/client/devis', [DevisController::class, 'clientIndex'])
    ->middleware('auth')
    ->name('client.devis');

    











    Route::middleware(['auth'])->group(function () {

    /*
    |---------------- ADMIN ----------------|
    */
    Route::get('/admin/devis', [DevisController::class, 'adminIndex'])
        ->name('admin.devis');

    Route::post('/admin/devis/{id}/status', [DevisController::class, 'changeStatus']);

    Route::post('/admin/devis/{id}/assign', [DevisController::class, 'assign']);


    /*
    |---------------- CLIENT ----------------|
    */
    Route::get('/client/devis', [DevisController::class, 'clientIndex'])
        ->name('client.devis');

    Route::post('/devis', [DevisController::class, 'store'])
        ->name('devis.store');

});






Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::get('/ouvrier/travaux', [TravailController::class, 'myTravaux']);

// الجديد 
Route::get('/ouvrier/planning', function () {
    return view('ouvrier.planning');
})->middleware('auth')->name('ouvrier.planning');


Route::get('/stage', [StageRequestController::class, 'create']);
Route::post('/stage', [StageRequestController::class, 'store']);

Route::get('/admin/stages', [StageRequestController::class, 'index']);


Route::post('/job', [JobRequestController::class, 'store']);
Route::get('/admin/jobs', [JobRequestController::class, 'index']);
Route::get('/job', function () {
    return view('jobs.job');
});


Route::get('/admin/jobs/accept/{id}', [JobRequestController::class, 'accept']);
Route::get('/admin/jobs/reject/{id}', [JobRequestController::class, 'reject']);

Route::get('/admin/jobs/delete/{id}', [JobRequestController::class, 'destroy']);


Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/clients', [ClientController::class, 'index'])->name('admin.clients');

});



Route::get('/chat', [ChatController::class, 'index']);
Route::post('/chat/send', [ChatController::class, 'send']);
Route::post('/chat/reply', [ChatController::class, 'reply']);