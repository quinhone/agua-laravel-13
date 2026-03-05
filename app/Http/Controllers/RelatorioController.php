<?php

namespace App\Http\Controllers;

use App\Models\Leitura;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioController extends Controller
{
    private const MESES = [
        'Janeiro',
        'Fevereiro',
        'Março',
        'Abril',
        'Maio',
        'Junho',
        'Julho',
        'Agosto',
        'Setembro',
        'Outubro',
        'Novembro',
        'Dezembro'
    ];

    public function index(Request $request)
    {
        return Inertia::render('Relatorio/Index', [
            'meses' => self::MESES,
            'filters' => $request->only('mes_ref', 'data_ini', 'data_fim'),
        ]);
    }

    public function pdf(Request $request)
    {
        $query = Leitura::forUser(auth()->id())
            ->byMesRef($request->mes_ref)
            ->byDateRange($request->data_ini, $request->data_fim)
            ->orderBy('data', 'asc');

        $leituras = $query->get();
        $user = auth()->user();

        $pdf = Pdf::loadView('pdf.relatorio', compact('leituras', 'user'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('relatorio-agua-' . now()->format('Y-m-d') . '.pdf');
    }
}
