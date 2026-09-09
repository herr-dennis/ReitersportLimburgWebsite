<?php

use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('login', function (Request $request) {



});
Route::get('/news', function (Request $request) {

    try{
        $data = DB::table('offers')->get();
        return response()->json($data);

    }
    catch(\Exception $e){
    return response()->json(["error" => $e->getMessage()]);
    }

})->name('api.news');


Route::get("/marken", function (Request $request) {

    $disk = Storage::disk('public');
    $folder = 'marken';
    $exts = ['jpg','jpeg','png','webp','svg','avif'];

    //Wenn der Ordner nicht existiert, dann return Json
    if (!$disk->exists($folder)) return response()->json([]);

    $files = array_filter($disk->files($folder), function($p) use ($exts){
        return in_array(strtolower(pathinfo($p, PATHINFO_EXTENSION)), $exts, true);
    });

    sort($files, SORT_NATURAL | SORT_FLAG_CASE);

    // Nur URLs zurück
    $logos = array_map(fn($p) => [
        'name' => pathinfo($p, PATHINFO_FILENAME),
        'url'  => asset('storage/'.$p)
    ], $files);

    return response()->json($logos);

});

Route::post('/offer', function (Request $request) {

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'price' => ['required', 'string', 'max:255'],
        'image' => ['nullable', 'image', 'max:5120'],
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('offers', 'public');
    }

    $offer = Offer::query()->create([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'price' => $validated['price'],
        'image' => $imagePath,
    ]);

    return response()->json([
        'message' => 'Offer erstellt',
        'offer' => $offer,
    ], 201);
});
