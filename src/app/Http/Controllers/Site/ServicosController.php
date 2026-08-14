<?php 

namespace App\Http\Controllers\Site;


use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use App\Models\Servicos;

class ServicosController extends Controller
{
    public function servicos(): View
    {
        $listaServicos = Servicos::where('status_servicos', 'ATIVO')->inRandomOrder()->get();

        return view('site.servicos.service', compact('listaServicos'));
    }
}