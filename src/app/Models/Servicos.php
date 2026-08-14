<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Servicos extends Model{
    protected $table = 'tbl_servicos';
    protected $primaryKey = 'id_servico';

    public $timestamps = false;

    protected $fillable = [
        'nome_servicos',
        'descricao_servicos',
        'status_servicos',
    ];
}