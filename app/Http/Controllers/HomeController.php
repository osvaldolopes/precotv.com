<?php

namespace App\Http\Controllers;

use App\Models\Departament;
use App\Models\Mercador_view;

class HomeController extends Controller
{
    public function home($dp_id)
    {
        // Departamento atual (imagem, título, texto, linhas por tela e segundos)
        $depto = Departament::where('departament_id', $dp_id)->firstOrFail();

        // Vêm da tabela departaments (mínimo 1 para o chunk não quebrar)
        $porSlide = max(1, (int) $depto->paginate); // linhas por tela
        $segundos = max(1, (int) $depto->segundos); // tempo de cada tela

        // Produtos do departamento, já divididos em telas
        $slides = Mercador_view::where('departament_id', $dp_id)
            ->orderBy('prod_cod')
            ->get()
            ->chunk($porSlide);

        return view('home', [
            'depto' => $depto,
            'slides' => $slides,
            'porSlide' => $porSlide,
            'segundos' => $segundos,
            'proximaPagina' => null, // sem paginação: o JS recarrega a própria página
        ]);
        dd($porSlide, $segundos, $slides->count());
    }
}