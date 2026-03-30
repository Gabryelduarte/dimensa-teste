<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conveniada extends Model
{
    use HasFactory;

    protected $table = 'conveniadas';
    protected $fillable = ['codigo', 'nome'];

    public function operacoes()
    {
        return $this->hasMany(Operacao::class);
    }
}
