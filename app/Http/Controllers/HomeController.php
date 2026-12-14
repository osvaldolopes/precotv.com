<?php

namespace App\Http\Controllers;

use App\Models\Departament;
use App\Models\Mercador_view;

class HomeController extends Controller
{
    private const POR_SLIDE = 13; // linhas por tela

    private const SEGUNDOS = 20; // tempo de cada tela

    public function home($dp_id)
    {
        // Departamento atual (imagem, título e texto do painel)
        $depto = Departament::where('departament_id', $dp_id)->firstOrFail();

        // Produtos do departamento, já divididos em telas
        $slides = Mercador_view::where('departament_id', $dp_id)
            ->orderBy('prod_cod')
            ->get()
            ->chunk(self::POR_SLIDE);

        return view('home', [
            'depto' => $depto,
            'slides' => $slides,
            'porSlide' => self::POR_SLIDE,
            'segundos' => self::SEGUNDOS,
            'proximaPagina' => null, // sem paginação: o JS recarrega a própria página
        ]);
    }
}