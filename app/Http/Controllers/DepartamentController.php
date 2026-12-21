<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Departament;

class DepartamentController extends Controller
{
    // GET /departament — formulário + lista de departamentos cadastrados
    public function departament()
    {
        $departaments = Departament::orderBy('departament_id')->get();

        return view('admin.departament', compact('departaments'));
    }

    // POST /departament/create
    public function create(Request $request)
    {
        $data = $request->validate([
            'departament_id'  => 'required|integer|min:1|unique:departaments,departament_id',
            'paginate'        => 'required|integer|min:1|max:100',
            'segundos'        => 'required|integer|min:1|max:600',
            'dep_description' => 'required|string|max:120',
            'dep_texto'       => 'nullable|string|max:255',
            'img_url'         => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:25600',
        ]);

        // Salva o arquivo em public/assets/img e guarda só o nome no banco
        if ($request->hasFile('img_url')) {
            $file = $request->file('img_url');
            $name = Str::uuid() . '.' . $file->extension();

            $file->move(public_path('assets/img'), $name);

            $data['img_url'] = $name;
        }

        Departament::create($data);

        return redirect()
            ->route('departament')
            ->with('success', 'Departamento cadastrado com sucesso!');
    }

    // DELETE /departament/{departamentId}
    public function destroy($departamentId)
    {
        $departament = Departament::where('departament_id', $departamentId)->firstOrFail();

        // Remove também o arquivo da imagem, se existir
        if ($departament->img_url) {
            File::delete(public_path('assets/img/' . $departament->img_url));
        }

        Departament::where('departament_id', $departamentId)->delete();

        return redirect()
            ->route('departament')
            ->with('success', 'Departamento excluído com sucesso!');
    }
}