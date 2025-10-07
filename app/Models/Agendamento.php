<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    // Caso sua tabela seja singular
    protected $table = 'agendamentos'; 

    // Campos que podem ser preenchidos via create()
    protected $fillable = [ // define quais campos podem ser preenchidos via create() ou update(). Medida de seguranda Mass Assignment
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
        return $this->belongsTo(User::class); // cria uma relação Agendamento pertence a um User, ou seja, cada agendamento pertence a 1 usuário
    }
}

//A model representa uma tabela do banco de dados