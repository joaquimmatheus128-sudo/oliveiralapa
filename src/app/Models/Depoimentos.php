<?php

namespace App\Models;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Model;

class Depoimentos extends Model{
    protected $table = 'tbl_depoimento';
    protected $primaryKey = 'id_depoimento';

    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'nome_depoimento',
        'conteudo_depoimento',
        'status_depoimento',
    ];

    // Um cliente pode ter muitos depoimentos
    public function DepoimentoCliente(){
    return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

}