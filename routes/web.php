<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeituraController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Redirect root to dashboard or login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        // Stats cards
        $leituras = \App\Models\Leitura::where('user_id', $user->id)
            ->orderBy('data', 'desc')
            ->get();

        $ultimaLeitura = $leituras->first();
        $consumoHoje = $ultimaLeitura?->consumo ?? 0;

        $mesAtual = now()->month;
        $anoAtual = now()->year;
        $leiturasDoMes = $leituras->filter(fn($l) => $l->data->month == $mesAtual && $l->data->year == $anoAtual);
        $totalMes = $leiturasDoMes->sum('consumo');
        $mediadiaria = $leiturasDoMes->count() > 0 ? $leiturasDoMes->avg('consumo') : 0;

        // Chart: last 30 days
        $chartData = \App\Models\Leitura::where('user_id', $user->id)
            ->where('data', '>=', now()->subDays(30))
            ->orderBy('data')
            ->get(['data', 'consumo'])
            ->map(fn($l) => [
                'label' => $l->data->format('d/m'),
                'consumo' => (float) $l->consumo,
            ]);

        return \Inertia\Inertia::render('Dashboard', [
            'stats' => [
                'consumoHoje' => round($consumoHoje, 3),
                'totalMes' => round($totalMes, 3),
                'mediaDiaria' => round($mediadiaria, 3),
                'statusUltimo' => $ultimaLeitura?->status ?? 'N/A',
            ],
            'chartData' => $chartData,
        ]);
    })->name('dashboard');

    // Leituras (CRUD)
    Route::resource('leituras', LeituraController::class)->except(['show', 'create', 'edit']);

    // Relatório
    Route::get('/relatorio', [RelatorioController::class, 'index'])->name('relatorio.index');
    Route::get('/relatorio/pdf', [RelatorioController::class, 'pdf'])->name('relatorio.pdf');
});
