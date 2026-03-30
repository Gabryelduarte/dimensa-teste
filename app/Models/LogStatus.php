<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogStatus extends Model
{
    protected $table = 'log_statuses';

    protected $fillable = [
        'operacao_id',
        'status_anterior',
        'status_atual',
        'user_id',
        'alterado_em',
    ];

    public $timestamps = false;

    public function operacao(): BelongsTo
    {
        return $this->belongsTo(Operacao::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}