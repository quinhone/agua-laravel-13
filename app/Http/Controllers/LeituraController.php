<?php

namespace App\Http\Controllers;

use App\Models\Leitura;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeituraController extends Controller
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
        $query = Leitura::forUser(auth()->id())
            ->byMesRef($request->mes_ref)
            ->byDateRange($request->data_ini, $request->data_fim)
            ->orderBy('data', 'desc');

        $leituras = $query->paginate(20)->withQueryString();

        return Inertia::render('Leituras/Index', [
            'leituras' => $leituras,
            'filters' => $request->only('mes_ref', 'data_ini', 'data_fim'),
            'meses' => self::MESES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reading_date' => 'required|date',
            'leitura' => 'required|numeric|min:0',
            'mes_ref' => 'nullable|string|max:20',
        ]);

        $user = auth()->user();

        // Find the immediately preceding reading (by date)
        $anterior = Leitura::forUser($user->id)
            ->where('data', '<=', $validated['reading_date'])
            ->orderBy('data', 'desc')
            ->orderBy('id', 'desc')
            ->skip(0)->first();

        // If the anterior is the same date as new, look for strictly before
        if ($anterior && $anterior->data->format('Y-m-d') === $validated['reading_date']) {
            $anterior = null;
        }

        $consumo = $anterior ? max(0, $validated['leitura'] - $anterior->leitura) : null;
        $status = $this->calcularStatus($consumo);

        Leitura::create([
            'user_id' => $user->id,
            'data' => $validated['reading_date'],
            'leitura' => $validated['leitura'],
            'consumo' => $consumo,
            'mes_ref' => $validated['mes_ref'] ?? null,
            'status' => $status,
        ]);

        return redirect()->route('leituras.index')->with('success', 'Leitura cadastrada com sucesso!');
    }

    public function update(Request $request, Leitura $leitura)
    {
        abort_if($leitura->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'reading_date' => 'required|date',
            'leitura' => 'required|numeric|min:0',
            'mes_ref' => 'nullable|string|max:20',
        ]);

        // Recalculate consumption
        $anterior = Leitura::forUser(auth()->id())
            ->where('data', '<', $validated['reading_date'])
            ->orderBy('data', 'desc')
            ->first();

        $consumo = $anterior ? max(0, $validated['leitura'] - $anterior->leitura) : null;
        $status = $this->calcularStatus($consumo);

        $leitura->update([
            'data' => $validated['reading_date'],
            'leitura' => $validated['leitura'],
            'consumo' => $consumo,
            'mes_ref' => $validated['mes_ref'] ?? null,
            'status' => $status,
        ]);

        return redirect()->route('leituras.index')->with('success', 'Leitura atualizada com sucesso!');
    }

    public function destroy(Leitura $leitura)
    {
        abort_if($leitura->user_id !== auth()->id(), 403);
        $leitura->delete();
        return redirect()->route('leituras.index')->with('success', 'Leitura excluída com sucesso!');
    }

    private function calcularStatus(?float $consumo): ?string
    {
        if ($consumo === null)
            return null;
        if ($consumo > 1.5)
            return 'Muito Alto';
        if ($consumo > 0.8)
            return 'Alto';
        return 'Normal';
    }
}
