<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // ===== LOGIN E REGISTRO =====

    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credenciais = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credenciais, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => 'E-mail ou senha inválidos.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function password()
    {
        return view('admin.password');
    }

    public function register(Request $request)
    {
        return view('admin.register');
    }

    public function registered(UserRequest $request)
    {
        // INPUT DO FORM E VALIDAÇÃO DOS CAMPOS
        $input = $request->validated();

        // PERSISTINDO NO BANCO
        if (!User::where('email', $request->email)->first()) {
            $input['password'] = Hash::make($input['password']);
            User::create($input);

            return redirect('register');
        }

        return back()->withErrors(['email' => 'E-mail já cadastrado.']);
    }

    // ===== CADASTRO E LISTA DE USUÁRIOS =====

    public function index()
    {
        $users = User::orderBy('name')->paginate(10);

        return view('admin.user', compact('users'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'confirmed', Password::min(8)],
        ]);

        $dados['password'] = Hash::make($dados['password']);

        User::create($dados);

        return redirect()->route('users.index')
            ->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function destroy(Request $request, User $user)
    {
        // Impede que o usuário logado exclua a própria conta
        if ($request->user()->is($user)) {
            return redirect()->route('users.index')
                ->with('error', 'Você não pode excluir o seu próprio usuário.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuário excluído com sucesso!');
    }
}
