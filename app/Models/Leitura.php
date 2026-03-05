<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leitura extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'data',
        'leitura',
        'consumo',
        'mes_ref',
        'status',
    ];

    protected $casts = [
        'data' => 'date',
        'leitura' => 'decimal:3',
        'consumo' => 'decimal:3',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByDateRange($query, $dataIni, $dataFim)
    {
        if ($dataIni) {
            $query->where('data', '>=', $dataIni);
        }
        if ($dataFim) {
            $query->where('data', '<=', $dataFim);
        }
        return $query;
    }

    public function scopeByMesRef($query, $mesRef)
    {
        if ($mesRef) {
            $query->where('mes_ref', $mesRef);
        }
        return $query;
    }
}
