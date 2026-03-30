<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Operacao extends Model
{
    use HasFactory;

    protected $table = 'operacoes';

    protected $fillable = [
        'codigo_operacao',
        'cliente_id',
        'conveniada_id',
        'valor_requerido',
        'valor_desembolso',
        'valor_total_juros',
        'status',
        'taxa_operacao',
        'taxa_mora',
        'taxa_multa',
        'data_criacao',
        'data_pagamento',
        'produto',
    ];

    protected $casts = [
        'data_criacao' => 'date',
        'data_pagamento' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function conveniada()
    {
        return $this->belongsTo(Conveniada::class);
    }

    public function parcelas()
    {
        return $this->hasMany(Parcela::class);
    }

    public function logStatus()
    {
        return $this->hasMany(LogStatus::class);
    }
}

