<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes; // Ativa a exclusão suave

    // Informa quais campos podemos preencher
    protected $fillable = [
        'user_id', 
        'valor', 
        'cpf', 
        'documento', 
        'status'
    ];

    // Cria a ligação de que 1 Transação pertence a 1 Usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
