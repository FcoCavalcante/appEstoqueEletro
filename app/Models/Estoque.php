<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    // Define explicitamente o nome da tabela (opcional, por clareza)
    protected $table = 'estoque';

    // Campos que podem ser atribuídos em massa (mass assignment)
    protected $fillable = [
        'nomeprod',
        'marcaprod',
        'descprod',
        'qtdprod',
        'dtentradaprod',
        'dtsaidaprod',
    ];

    // Casts para tipos adequados quando o model for serializado ou usado
    protected $casts = [
        'qtdprod' => 'integer',
        'dtentradaprod' => 'datetime',
        'dtsaidaprod' => 'datetime',
    ];
}
