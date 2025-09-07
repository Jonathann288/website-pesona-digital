<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuletinController;
use App\Http\Controllers\CarouselBerandaController;
use App\Http\Controllers\DataOPDController;
use App\Http\Controllers\PesonaDigitalController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\ProfileLeaderController;
use App\Http\Controllers\ProfilProvinsiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CarouselKabupatenController;

//index
Route::get('/', [HomeController::class, 'showHome'])->name('home');

//pesona digital(publik)
Route::get('pesonaDigital', [PesonaDigitalController::class, 'index'])->name('pesonaDigital');

//halaman data OPD(publik)
Route::get('dataOPD', [DataOPDController::class, 'showOPD'])->name('dataOPD');

//Buletin(publik)
Route::get('Buletin', [BuletinController::class, 'showBuletin'])->name('Buletin');


//login(Admin)
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'authenticate']);


//halaman profile leader (publik)
Route::get('profilGubernur', [ProfileLeaderController::class, 'showGubernur'])->name('profilGubernur');
Route::get('profilWagub', [ProfileLeaderController::class, 'showWagub'])->name('profilWagub');
Route::get('profilSekda', [ProfileLeaderController::class, 'showSekda'])->name('profilSekda');


//halaman profile provinsi(publik)
Route::get('profilProvinsi', [ProfilProvinsiController::class, 'showProfile'])->name('profilProvinsi.show');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboardAdmin', [AdminController::class, 'dashboard'])->name('dashboardAdmin');

    //carousel Beranda
    Route::get('carouselBeranda', [CarouselBerandaController::class, 'index'])->name('beranda');
    Route::post('/beranda-carousel', [CarouselBerandaController::class, 'store'])->name('carouselBeranda.store');
    Route::get('/beranda-carousel', [CarouselBerandaController::class, 'index'])->name('carouselBeranda.index');
    Route::delete('/beranda-carousel/{id}', [CarouselBerandaController::class, 'destroy'])->name('carouselBeranda.destroy');
    Route::get('/beranda-carousel/{id}/edit', [CarouselBerandaController::class, 'edit'])->name('carouselBeranda.edit');
    Route::put('/beranda-carousel/{id}', [CarouselBerandaController::class, 'update'])->name('carouselBeranda.update');


    //profil pesona digital (admin)
    Route::get('PesonadigitalAdmin', [PesonaDigitalController::class, 'adminIndex'])->name('PesonadigitalAdmin');
    Route::post('PesonadigitalAdmin', [PesonaDigitalController::class, 'store'])->name('Pesonadigital.store');
    Route::delete('PesonadigitalAdmin/{id}', [PesonaDigitalController::class, 'destroy'])->name('Pesonadigital.destroy');
    Route::put('PesonadigitalAdmin/{id}', [PesonaDigitalController::class, 'update'])->name('Pesonadigital.update');

    // Profil Provinsi (Admin)
    Route::get('profilprovinsiAdmin', [ProfilProvinsiController::class, 'index'])->name('profilprovinsiAdmin');
    Route::post('profilprovinsiAdmin', [ProfilProvinsiController::class, 'store'])->name('profilprovinsiAdmin.store');
    Route::get('profilprovinsiAdmin/{id}/edit', [ProfilProvinsiController::class, 'edit'])->name('profilprovinsi.edit');
    Route::put('profilprovinsiAdmin/{id}', [ProfilProvinsiController::class, 'update'])->name('profilprovinsi.update');
    Route::delete('profilprovinsiAdmin/{id}', [ProfilProvinsiController::class, 'destroy'])->name('profilprovinsi.destroy');

    // Halaman buletin
    Route::get('/buletinAdmin', [BuletinController::class, 'index'])->name('buletinAdmin');
    Route::post('/buletinAdmin', [BuletinController::class, 'store'])->name('buletinAdmin.store');
    Route::put('/buletinAdmin/{id}', [BuletinController::class, 'update'])->name('buletinAdmin.update');
    Route::delete('/buletinAdmin/{id}', [BuletinController::class, 'destroy'])->name('buletinAdmin.destroy');

    //carousel kabupaten
    Route::get('carouselkabupaten', [CarouselKabupatenController::class, 'index'])->name('carouselkabupaten');
    Route::get('/kabupaten-carousel', [CarouselKabupatenController::class, 'index'])->name('carouselKabupaten.index');
    Route::post('/kabupaten-carousel', [CarouselKabupatenController::class, 'store'])->name('carouselKabupaten.store');
    Route::get('/kabupaten-carousel/{id}/edit', [CarouselKabupatenController::class, 'edit'])->name('carouselKabupaten.edit');
    Route::put('/kabupaten-carousel/{id}', [CarouselKabupatenController::class, 'update'])->name('carouselKabupaten.update');
    Route::delete('/kabupaten-carousel/{id}', [CarouselKabupatenController::class, 'destroy'])->name('carouselKabupaten.destroy');

    //profile leader
    Route::get('profileLeader', [ProfileLeaderController::class, 'index'])->name('profileLeader.index');
    Route::post('profileLeader', [ProfileLeaderController::class, 'store'])->name('profileLeader.store');
    Route::get('profileLeader/{id}/edit', [ProfileLeaderController::class, 'edit'])->name('profileLeader.edit');
    Route::put('profileLeader/{id}', [ProfileLeaderController::class, 'update'])->name('profileLeader.update');
    Route::delete('profileLeader/{id}', [ProfileLeaderController::class, 'destroy'])->name('profileLeader.destroy');

    //data OPD
    Route::get('/dataOPDAdmin', [DataOPDController::class, 'index'])->name('dataOPDAdmin');
    Route::post('/dataOPDAdmin', [DataOPDController::class, 'store'])->name('dataOPDAdmin.store');
    Route::put('/dataOPDAdmin/{id}', [DataOPDController::class, 'update'])->name('dataOPDAdmin.update');
    Route::delete('/dataOPDAdmin/{id}', [DataOPDController::class, 'destroy'])->name('dataOPDAdmin.destroy');

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});