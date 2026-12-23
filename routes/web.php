<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermitController;
use Illuminate\Support\Facades\Route;
Route::redirect('/', '/permits');
Route::get('/login',[AuthController::class,'show'])->name('login');
Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');
Route::get('/verify/{uuid}',[PermitController::class,'verify'])->name('permits.verify');
Route::get('/verify/{uuid}/pdf',[PermitController::class,'publicPdf'])->name('permits.public-pdf');
Route::middleware(['auth','admin'])->group(function(){
 Route::resource('permits',PermitController::class);
 Route::get('/permits/{permit}/pdf',[PermitController::class,'download'])->name('permits.download');
});
