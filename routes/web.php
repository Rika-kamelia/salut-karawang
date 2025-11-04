<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ChatbotController;

// Chatbot route
Route::post('/chatbot/reply', [ChatbotController::class, 'getReply'])->name('chatbot.reply');

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman informasi umum
Route::get('/jurusan', fn() => view('jurusan'));
Route::get('/jalur-masuk', fn() => view('jalur'));
Route::get('/biaya', fn() => view('biaya'));
Route::get('/pembelajaran', fn() => view('pembelajaran'));
Route::get('/ujian', fn() => view('ujian'));
Route::get('/pendaftaran', fn() => view('pendaftaran'));
Route::get('/tanya-salut', fn() => view('tanya'));
Route::get('/tentang', fn() => view('tentang'));

// Halaman akses kode
Route::get('/akses', function () {
    return view('akses');
});

// Proses kode akses
Route::post('/akses', function (Request $request) {
    $kodeBenar = 'SALUT2025'; // ganti sesuai kebutuhan

    if ($request->input('kode') === $kodeBenar) {
        // Langsung ke halaman kendala tanpa simpan session
        return redirect('/kendala?kode=' . $kodeBenar);
    } else {
        return back()->with('error', 'Kode salah, silakan coba lagi.');
    }
});

// Halaman kendala (video)
Route::get('/kendala', function (Request $request) {
    $kodeBenar = 'SALUT2025';

    // Cek apakah kode dikirim di URL dan benar
    if ($request->query('kode') !== $kodeBenar) {
        return redirect('/akses');
    }

    return view('kendala');
});

// Logout (opsional, kalau nanti mau dipakai)
Route::get('/keluar', function () {
    return redirect('/');
});

// Fakultas routes
Route::prefix('fakultas')->group(function () {
    Route::get('/fst', fn() => view('fakultas.fst'));
    Route::get('/fhisip', fn() => view('fakultas.fhisip'));
    Route::get('/feb', fn() => view('fakultas.feb'));
    Route::get('/fkip', fn() => view('fakultas.fkip'));
});
