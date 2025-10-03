<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    // Caso sua tabela seja singular
    protected $table = 'agendamentos'; 

    // Campos que podem ser preenchidos via create()
    protected $fillable = [
        'user_id',
        'telefone',
        'servico',
        'data',
        'hora',
        'observacoes'
    ];

    // Relação com User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
