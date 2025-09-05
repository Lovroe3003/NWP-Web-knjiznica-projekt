<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Member\CatalogController;
use App\Http\Controllers\Member\MemberRequestController;
use App\Http\Controllers\LoanRequestController;
use App\Http\Controllers\Member\LoanController as MemberLoanController;
use App\Http\Controllers\Exports\BookExportController;
use App\Http\Controllers\Exports\UserExportController;



Route::get('/', function () {
    return view('welcome');
});

// Breeze autentifikacijske rute (već generirane)
require __DIR__.'/auth.php';

// Dashboard redirect ovisno o ulozi nakon prijave
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isLibrarian()) {
        return redirect()->route('librarian.dashboard');
    }
    return redirect()->route('member.dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Admin rute - samo admin može pristupiti
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Rukovanje korisnicima
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'delete'])->name('users.delete');

    //Export
    Route::get('/users/export/members.xlsx', [UserExportController::class, 'membersXlsx'])->name('users.export.members.xlsx');
});

// Knjižničar rute - admin i librarian mogu pristupiti
Route::middleware(['auth', 'role:admin,librarian'])->prefix('librarian')->name('librarian.')->group(function () {
    Route::get('/dashboard', function () {
        return view('librarian.dashboard');
    })->name('dashboard');
    
    // Knjige
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    
    // Autori
    Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
    Route::get('/authors/create', [AuthorController::class, 'create'])->name('authors.create');
    Route::post('/authors', [AuthorController::class, 'store'])->name('authors.store');
    Route::delete('/authors/{author}', [AuthorController::class, 'delete'])->name('authors.delete');

    // Kategorije
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'delete'])->name('categories.delete');

    // Pposudba knjige
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index'); // popis posudbi
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create'); // forma za novu posudbu
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store'); // spremanje posudbe
    Route::patch('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return'); // označi vraćeno

    Route::get('/requests', [LoanRequestController::class, 'index'])->name('requests.index');
    Route::patch('/requests/{loanRequest}/approve', [LoanRequestController::class, 'approve'])->name('requests.approve');
    Route::patch('/requests/{loanRequest}/decline', [LoanRequestController::class, 'decline'])->name('requests.decline');

    //Export
    Route::get('/books/export.xlsx', [BookExportController::class, 'xlsx'])->name('books.export.xlsx');
});

// Član rute - svi prijavljeni korisnici mogu pristupiti
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', function () {
        return view('member.dashboard');
    })->name('dashboard');
    
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::post('/requests', [MemberRequestController::class, 'store'])->name('requests.store');

    Route::get('/requests', [MemberRequestController::class, 'index'])->name('requests.index'); // Moji zahtjevi
    Route::get('/loans', [MemberLoanController::class, 'index'])->name('loans.index');         // Moje posudbe
});

// Javni katalog (bez prijave) - opcijski
Route::get('/catalog-public', function () {
    return view('catalog.public');
})->name('catalog.public');