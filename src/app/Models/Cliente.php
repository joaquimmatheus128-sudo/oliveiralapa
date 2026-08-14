<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;

class Cliente extends Model{
    protected $table = 'tbl_cliente';
    protected $primaryKey = 'id_cliente';

    public $timestamps = false;

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'foto_cliente',
        'status_cliente',
    ];

        // Relacionamento um CLIENTE pertence a muitos DEPOIMENTOS

    public function ClienteDepoimento(){

        return $this->hasMany(Depoimentos::class, 'id_cliente', 'id_cliente');



    }
}