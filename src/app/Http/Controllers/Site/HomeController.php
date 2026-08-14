<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use App\Models\Depoimentos;
use App\Models\Servicos;
use App\Models\Galeria;

class HomeController extends Controller
{
    public function home(): View
    {
        $listaDepo = Depoimentos::where('status_depoimento', 'ATIVO')->inRandomOrder()->get();

        $listaServicos = Servicos::where('status_servicos', 'ATIVO')->inRandomOrder()->take(4)->get();

        $listaGaleria = Galeria::where('status_galeria', 'ATIVO')->inRandomOrder()->get();

        return view('site.home.home', compact('listaServicos', 'listaGaleria', 'listaDepo'));
    }
}
