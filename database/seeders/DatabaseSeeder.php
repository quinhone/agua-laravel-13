<?php

namespace Database\Seeders;

use App\Models\Leitura;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@agua.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // Seed 15 readings over the last 2 months
        $meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        $baseReading = 1000.000;
        $readings = [];

        for ($i = 45; $i >= 0; $i -= 3) {
            $date = now()->subDays($i)->format('Y-m-d');
            $baseReading += rand(5, 25) / 10; // 0.5 to 2.5 m³
            $readings[] = ['data' => $date, 'leitura' => round($baseReading, 3)];
        }

        // Delete existing readings for this user to avoid duplicates
        Leitura::where('user_id', $user->id)->delete();

        $prev = null;
        foreach ($readings as $idx => $r) {
            $consumo = $prev ? max(0, $r['leitura'] - $prev['leitura']) : null;
            $status = null;
            if ($consumo !== null) {
                if ($consumo > 1.5)
                    $status = 'Muito Alto';
                elseif ($consumo > 0.8)
                    $status = 'Alto';
                else
                    $status = 'Normal';
            }
            $mesRef = $meses[(int) date('n', strtotime($r['data'])) - 1];

            Leitura::create([
                'user_id' => $user->id,
                'data' => $r['data'],
                'leitura' => $r['leitura'],
                'consumo' => $consumo,
                'mes_ref' => $mesRef,
                'status' => $status,
            ]);
            $prev = $r;
        }
    }
}
