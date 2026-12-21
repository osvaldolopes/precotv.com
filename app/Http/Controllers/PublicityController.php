<?php

namespace App\Http\Controllers;

use App\Models\Publicity;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicityController extends Controller
{
    // Formulário de cadastro (com a lista de departamentos)
    public function publicity()
    {
        $departaments = DB::table('departaments')
            ->orderBy('departament_id')
            ->get(['departament_id as id', 'dep_description as nome']);

        return view('admin.publicity', compact('departaments'));
    }

    // Salva a propaganda (YouTube ou vídeo enviado) vinculada a um departamento
    public function create(Request $request)
    {
        $request->validate([
            'pub_departament_id' => 'required|integer|exists:departaments,departament_id',
            'pub_description'    => 'required|string|max:100',
            'tipo'               => 'required|in:youtube,upload',
            'pub_url'            => 'required_if:tipo,youtube|nullable|string|max:255',
            'pub_video'          => 'required_if:tipo,upload|nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:512000', // KB
        ]);

        $pubUrl = null;
        $pubVideo = null;

        if ($request->tipo === 'upload') {
            $diretorio = public_path('assets/video');
            File::ensureDirectoryExists($diretorio);

            $arquivo = $request->file('pub_video');
            $nome = Str::uuid() . '.' . $arquivo->getClientOriginalExtension();
            $arquivo->move($diretorio, $nome);

            $pubVideo = 'assets/video/' . $nome;
        } else {
            // Aceita watch?v=, youtu.be/, embed/, shorts/ e live/
            preg_match(
                '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~',
                $request->pub_url,
                $m
            );

            if (empty($m[1])) {
                throw ValidationException::withMessages([
                    'pub_url' => 'Informe uma URL válida do YouTube.',
                ]);
            }

            $id = $m[1];
            $pubUrl = "https://www.youtube.com/embed/{$id}?autoplay=1&mute=1&loop=1&playlist={$id}&controls=0";
        }

        Publicity::create([
            'pub_departament_id' => $request->pub_departament_id,
            'pub_description'    => $request->pub_description,
            'pub_url'            => $pubUrl,
            'pub_video'          => $pubVideo,
        ]);

        return redirect()->route('publicity')
            ->with('success', 'Propaganda cadastrada!')
            ->with('link', route('publicity.show', $request->pub_departament_id));
    }

    // Carrossel em tela cheia com todas as propagandas de um departamento
    public function show($dp_id)
    {
        abort_unless(
            DB::table('departaments')->where('departament_id', $dp_id)->exists(),
            404
        );

        $itens = $this->montarItens($this->propagandasDoDepartamento($dp_id));
        $urlItens = route('publicity.itens', $dp_id); // usada pelo JS para buscar a lista atualizada

        return view('admin.publicity-show', compact('itens', 'urlItens'));
    }

    // Lista atualizada (JSON) consultada pelo carrossel em segundo plano
    public function itens($dp_id)
    {
        $itens = $this->montarItens($this->propagandasDoDepartamento($dp_id));

        return response()->json($itens)->header('Cache-Control', 'no-store');
    }

    // Exibe uma única propaganda pelo id dela
    public function video($pub_id)
    {
        $pub = Publicity::findOrFail($pub_id);

        $itens = $this->montarItens(collect([$pub]));
        $urlItens = null; // propaganda avulsa não precisa de atualização

        return view('admin.publicity-show', compact('itens', 'urlItens'));
    }

    // Lista de propagandas, com filtro opcional por departamento (?departament=ID)
    public function list(Request $request)
    {
        $departaments = DB::table('departaments')
            ->orderBy('departament_id')
            ->get(['departament_id as id', 'dep_description as nome']);

        $departamentSelecionado = $request->query('departament');

        $publicities = Publicity::query()
            ->leftJoin('departaments', 'departaments.departament_id', '=', 'publicities.pub_departament_id')
            ->select('publicities.*', 'departaments.dep_description as dep_nome')
            ->when($departamentSelecionado, function ($query) use ($departamentSelecionado) {
                $query->where('publicities.pub_departament_id', $departamentSelecionado);
            })
            ->orderByDesc('publicities.pub_id')
            ->get();

        return view('admin.publicity-list', compact('departaments', 'publicities', 'departamentSelecionado'));
    }

    // Exclui a propaganda (e o arquivo de vídeo enviado, se houver)
    public function destroy($pub_id)
    {
        $pub = Publicity::findOrFail($pub_id);

        if ($pub->pub_video) {
            File::delete(public_path($pub->pub_video));
        }

        $pub->delete();

        return back()->with('success', 'Propaganda excluída!');
    }

    private function propagandasDoDepartamento($dp_id): Collection
    {
        return Publicity::where('pub_departament_id', $dp_id)
            ->orderBy('pub_id')
            ->get();
    }

    // Converte as propagandas em itens simples para o carrossel (JS)
    private function montarItens(Collection $pubs): Collection
    {
        return $pubs->map(function ($p) {
            if ($p->pub_video) {
                return [
                    'tipo' => 'video',
                    'src'  => asset($p->pub_video),
                    'nome' => $p->pub_description,
                ];
            }

            if ($p->pub_url && preg_match('~youtube\.com/embed/([A-Za-z0-9_-]{11})~', $p->pub_url, $m)) {
                return [
                    'tipo' => 'youtube',
                    'id'   => $m[1],
                    'nome' => $p->pub_description,
                ];
            }

            if ($p->pub_url) {
                return [
                    'tipo' => 'imagem',
                    'src'  => $p->pub_url,
                    'nome' => $p->pub_description,
                ];
            }

            return null;
        })->filter()->values();
    }
}