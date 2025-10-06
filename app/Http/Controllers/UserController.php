<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Models\Agendamento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


//NOMES DAS FUNÇÕES O MESMO QUE ESTÃO NA ROTA

class UserController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::all();
        return view('index', compact('agendamentos'));
    }

    public function login()
    {
        return view('login');
    }

    public function loginStore(LoginUserRequest $request)
    {
        $credentials = [ //Array com CPF e senha que será passado para o Auth::attempt
            'cpf' => $request->input('cpf'), // isso aqui é enviado para o array que vem do form via POST input()
            'password' => $request->input('password'), // aqui a mesma coisa do CPF
        ];

        if (Auth::attempt($credentials)) { //tenta autenticar o usuário comparando as credenciais fornecidas
            $request->session()->regenerate(); // isso é uma camada de segurança, ele regenera o ID da sessão após o login
            return redirect()->route('agendamento.create')->with('success', 'Login realizado com sucesso!');
        }

        return back()->withErrors(['cpf' => 'Credenciais inválidas.'])->withInput();
    }
    // public function loginStore(LoginUserRequest $request)
    // {
    //     // Validação que vem do StoreUserRequest
    //     $cpf = $request->cpf;
    //     $password = $request->password;

    //     // Busca o usuário pelo CPF
    //     $user = User::where('cpf', $cpf)->first();

    //     if (!$user) {
    //         return back()->withErrors(['cpf' => 'Usuário não encontrado.'])->withInput();
    //     }

    //     // Verifica a senha
    //     if (!Hash::check($password, $user->password)) {
    //         return back()->withErrors(['password' => 'Senha incorreta.'])->withInput();
    //     }

    //     Auth::login($user);

    //     // Redireciona para o dashboard
    //     return redirect()->route('user.index')->with('success', 'Login realizado com sucesso!');
    // }


    public function dashboard()
    {
        return view('dashboard');
    }

    public function createUser()
    {
        return view('create');
    }

    public function store(StoreUserRequest $request)
    {
        User::create($request->all()); //cria um novo registro no banco de dados
        return redirect()->route('user.login')->with('success', 'Usuário cadastrado!');
    }

    public function esqueciSenha()
    {
        return view('esqueciSenha');
    }

    public function esqueciSenhaStore(Request $request)
    {
        // valida os campos
        $request->validate([
            'cpf' => 'required',
            'email' => 'required|email'
        ]);

        // aqui faz a busca do usuário que tenha esse cpf e esse email juntos

        $user = User::where('cpf', $request->cpf)->where('email', $request->email)->first();

        //verifica se foi encontrado algum usuário
        if (!$user) {
            return back()->withErrors(['erro' => 'CPF e e-mail não correspondem a nenhum usuário.']);
        }

        //se chegou até aqui, é porque foi encontrado algum usuário com as credenciais válidas
        return redirect()->route('user.redefinirSenha', ['id' => $user->id]);
    }

    public function redefinirSenha($id)
    {
        $user = User::findOrFail($id); //garante que o usuário exista
        return view('redefinirSenha', compact('user'));
    }


    public function atualizaSenha(Request $request, $id)
    {
        //Validação básica
        $request->validate([
            'senhaNova' => 'required|min:6',
            'confirmacaoSenha' => 'required|same:senhaNova',
        ], [
            'confirmacaoSenha.same' => 'As senhas não coincidem.',
            'senhaNova.min' => 'A nova senha deve ter no mínimo 6 caracteres.',
        ]);

        //Busca o usuário
        $user = User::findOrFail($id);

        //Atualiza a senha com hash
        $user->password = Hash::make($request->senhaNova);
        $user->save();

        //Redirecionamento
        return redirect()->route('user.login')->with('success', 'Senha redefinida com sucesso!');
    }
}
