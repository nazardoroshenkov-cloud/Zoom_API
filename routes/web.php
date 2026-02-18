<?php

use App\Facades\Telegram;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZoomController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

$webhook = Http::post('https://api.telegram.org/bot'. env('TELEGRAM_BOT_TOKEN').'/setWebhook', [
    'url' => 'https://15fb-176-241-139-28.ngrok-free.app/api/webhook'
])->json();
// dd($webhook);
Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/contact', [IndexController::class, 'contact'])->name('contact');

Route::get('/zoom', [IndexController::class, 'zoom'])->name('zoom');
Route::get('/create-zoom', [IndexController::class, 'createZoom'])->name('zoom.create.page');
Route::post('/zoom/meetings', [ZoomController::class, 'createMeeting'])->name('zoom.meetings.create');

Route::get('/webhook-data', function() {
    dd(Cache::get('webhook-data'));
});
