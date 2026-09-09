<?php

use App\Models\Stuff;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
// Startseite (greift globalen Fallback)
Route::get('/', fn() => view('mainPage'))->name('home');

// --- DE-Routen: Slugs auflösen & Laufzeit-Locale setzen ---
App::setLocale('de'); // damit __() hier DE-Slugs liefert
Route::middleware('locale.de')->group(function () {
    Route::get(__('messages.routes.impressum'), fn() => view('impressumView'))->name('de.impressum');
    Route::get(__('messages.routes.dataprotection'), fn() => view('datenschutzView'))->name('de.datenschutz');
    Route::get(__('messages.routes.animalfeed'), fn() => view('tierfutterView'))->name('de.tierfutter');
    Route::get(__('messages.routes.horses'), fn() => view('pferdeView'))->name('de.pferdebedarf');
    Route::get(__('messages.routes.rider'), fn() => view('reiterView'))->name('de.reiter');
    Route::get(__('messages.routes.shop'), fn() => view('shopView'))->name('de.geschäft');
    Route::get(__('messages.routes.contact'), fn() => view('contactView'))->name('de.contact');
    Route::get(__('messages.routes.garden'), fn() => view('gardenView'))->name('de.garten');
});

// --- NL-Routen: Slugs auflösen & Laufzeit-Locale setzen ---
App::setLocale('nl'); // damit __() hier NL-Slugs liefert
Route::middleware('locale.nl')->group(function () {
    Route::get(__('messages.routes.impressum'), fn() => view('impressumView'))->name('nl.impressum');     // Colofon
    Route::get(__('messages.routes.dataprotection'), fn() => view('datenschutzView'))->name('nl.datenschutz'); // Privacybeleid
    Route::get(__('messages.routes.animalfeed'), fn() => view('tierfutterView'))->name('nl.tierfutter');
    Route::get(__('messages.routes.horses'), fn() => view('pferdeView'))->name('nl.pferdebedarf');
    Route::get(__('messages.routes.rider'), fn() => view('reiterView'))->name('nl.reiter');
    Route::get(__('messages.routes.shop'), fn() => view('shopView'))->name('nl.geschäft');
    Route::get(__('messages.routes.contact'), fn() => view('contactView'))->name('nl.contact');
    Route::get(__('messages.routes.garden'), fn() => view('gardenView'))->name('nl.tuin');
});


Route::get("/login", fn() => view('loginView'))->name('login');

// Optional: App-Locale zurücksetzen (nicht zwingend)
App::setLocale(config('app.locale'));

// routes/web.php

Route::get("/admin", function () {

      if (!Auth::check()) {
          return redirect()->route('login');
      }

    return view('adminView');})->name('admin');


Route::get('/ruitersport limburg/{any?}', function ($any = null) {
    return redirect('/' . $any, 301);
})->where('any', '.*');

Route::get('/{page}.html', function ($page) {
    return redirect('/' . $page, 301);
});
Route::get('/{page}.html', function ($page) {
    return redirect('/' . $page, 301);
});

Route::get('/locale/{lang}', function ($lang) {
    if (! in_array($lang, ['de', 'nl'])) {
        $lang = 'nl'; // Fallback
    }

    Session::put('locale', $lang);
    App::setLocale($lang);

    return Redirect::to("/");
})->name('locale.switch');

Route::redirect('/index', '/', 301);
Route::redirect('/index.html', '/', 301);




Route::POST('/login', function (Request $request) {

    //Kleiner Check
    //Einfach abbrechen, keine Informationen liefern.
    try{
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:2'
        ]);
    }catch (\Exception $e){
        return response()->json(["message" => "Fehler"],501);
    }

    //Lädt aus Users
    if(!Auth::attempt(['email' => request('email'), 'password' => request('password')])){
        return response()->json(["message" => "Login fehlgeschlagen"], 400);
    }

    //Neue Session ID verhindert die Übernahme
    $request->session()->regenerate();

    return response()->json(["message" => "Login erfolgreich"],201);

});
Route::get('/me', function () {
    if (!Auth::check()) {
        return response()->json([
            'message' => 'Nicht eingeloggt'
        ],401);
    }

    return response()->json(
        Auth::user()->only(['id', 'name', 'role'])
    );
});
Route::get('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json([
        'message' => 'Logout erfolgreich'
    ]);
});

Route::get('/createUser', function () {

    try {
        return DB::transaction(function () {

            $stuff = Stuff::query()->firstOrCreate(
                [],
                ['admins' => 0]
            );

            if ($stuff->admins >= 4) {
                return response()->json([
                    'message' => 'Maximale Anzahl an Admins erreicht'
                ], 403);
            }

            $user = User::create([
                'name' => 'Admin',
                'email' => 'info@schwarz-und-web.de',
                'password' => Hash::make('Garfield123'),
            ]);

            $stuff->increment('admins');

            return response()->json([
                'message' => 'Admin erstellt',
                'user' => $user,
            ], 201);
        });

    } catch (\Exception $e) {

        return response()->json([
            'message' => 'Fehler beim Erstellen des Admins',
        ], 500);
    }

})->name('createUser');


Route::get('/{any}', function ($any) {
    if ($any === 'index.html') {
        return redirect('/', 301);
    }

    if (Str::startsWith($any, 'ruitersport limburg/')) {
        return redirect('/' . Str::after($any, 'ruitersport limburg/'), 301);
    }

    abort(404);
})->where('any', '.*');
