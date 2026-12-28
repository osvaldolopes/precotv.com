<?php

namespace App\Http\Controllers;

use App\Models\Mercador_parcial;
use App\Models\Product;
use App\Models\User;

class MercadorController extends Controller
{
    public function dashboard()
    {
        $mercadors     = Mercador_parcial::all();
        $contador      = Product::count(); // retorna só o número
        $totalUsuarios = User::count();

        return view('admin.dashboard', [
            'mercadors'     => $mercadors,
            'contador'      => $contador,
            'totalUsuarios' => $totalUsuarios,
        ]);
    }
}
