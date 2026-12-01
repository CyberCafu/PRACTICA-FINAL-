<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function (Request $request) {
    $ticketCounts = $request->user()->supportTickets()
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    $recentTickets = $request->user()->supportTickets()->latest()->take(5)->get();

    return view('dashboard', [
        'ticketCounts' => $ticketCounts,
        'ticketTotal' => $ticketCounts->sum(),
        'recentTickets' => $recentTickets,
    ]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/tickets', [AdminController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AdminController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}/status', [AdminController::class, 'updateStatus'])->name('tickets.status');
});

require __DIR__.'/auth.php';
