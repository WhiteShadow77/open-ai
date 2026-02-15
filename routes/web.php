<?php

use App\Services\GroqService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-ai', function (GroqService $aiService) {
    // 2. Laravel automatically creates the AIService instance here (Dependency Injection)

    // 3. Call the clean method we created
    $reply = $aiService->chat('Tell me a joke about programmers.');

    // 4. Return the result
    return $reply;
});

use App\Http\Controllers\PostController;

Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
