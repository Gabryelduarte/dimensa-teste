<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Parcela extends Model
{
    use HasFactory;

    protected $fillable = [
        'operacao_id',
        'numero',
        'data_vencimento',
        'valor',
        'status',
    ];

    protected $casts = [
        'data_vencimento' => 'date',
    ];

    public function operacao()
    {
        return $this->belongsTo(Operacao::class);
    }
}
