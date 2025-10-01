<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

Route::resource('/', MahasiswaController::class);

Route::get('/', function (Request $request) {
    $search = $request->input('search');

    $mahasiswas = Mahasiswa::when($search, function ($query, $search) {
        return $query->where('nama', 'like', "%{$search}%")
            ->orWhere('nim', 'like', "%{$search}%")
            ->orWhere('jurusan', 'like', "%{$search}%");
    })->paginate(5);

    return view('welcome', compact('mahasiswas', 'search'));
});

Route::resource('mahasiswa', MahasiswaController::class);
