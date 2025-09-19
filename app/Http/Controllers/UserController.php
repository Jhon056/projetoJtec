<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoRequest;
use App\Http\Requests\UserRequest;
use App\Models\Agendamento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {   
        return to_route('user.dashboard');
    }
    
    public function listarAgendamentos(){
        //BUSCA OS REGISTROS NO BANCO DE DADOS
        $agendamentos = \App\Models\Agendamento::with('user')->orderBy('id', 'asc')->get();
    
        //carrega a view
        return view('users.index', ['agendamentos' => $agendamentos]);
    }

    public function create()
    {
        return view('users.create');
    }
    //Pega os dados na User e injeta em $user
    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    public function store(UserRequest $request)
    {
        //validar o formulário
        $request->validated();

        //CADASTRA O USUÁRIO NO BANCO DE DADOS
        User::create([
            'name' => $request->nome,
            'email' => $request->email,
            'password' => bcrypt($request->senha)
        ]);
        //REDIRECIONA O USUÁRIO E APRESENTA MENSAGEM DE SUCESSO
        return redirect()->route('login')->with('sucess', 'Usuário cadastrado com sucesso!');
    }

    //FUNÇÃO DE 
    public function createAgendamento()
    {
        return view('users.agendamento');
    }
    public function storeAgendamento(AgendamentoRequest $request)
    {

        //Validação dos dados
        $request->validated();

        Agendamento::create([
            'user_id' => auth::id(),
            'servico' => $request->servico,
            'data' => $request->data,
            'observacoes' => $request->observacoes,
        ]);

        // Redireciona com mensagem de sucesso
        return redirect()->route('user.index')->with('success', 'Agendamento realizado com sucesso!');
    }

    public function login()
    {
        return view('users.login');
    }

    public function authenticate(Request $request)
    {
        $email = $request->email;
        $senha = $request->senha;

        // $usuario = User::where('email', $email)->first();

        $usuario = User::where('email', $request->email)->first();
        $login = Hash::check($request->senha, $usuario->password);

        if ($usuario && Hash::check($senha, $usuario->password)) {
            // Autentica o usuário no guard do Laravel
            Auth::login($usuario);

            // Redireciona para o form de agendamento
            return redirect()->route('agendamento.create');
        } else {
            return redirect()->back()->withErrors(['msg' => 'Credenciais inválidas']);
        }
    }


    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }
    //Aqui usa a Model User. Esse $user é o é o usuário da sessão atual que passa na rota
    public function update(UserRequest $request, User $user)
    {
        //Validar o formulário
        $request->validated();

        //Editar as informações do usuário no banco de dados
        $user->update([
            'name' => $request->nome,
            'email' => $request->email,
            'password' => Hash::make($request->senha)
        ]);

        //REDIRECIONA O USUÁRIO E APRESENTA MENSAGEM DE SUCESSO
        return redirect()->route('user.show', ['user' => $user])->with('sucess', 'Usuário editado com sucesso!');
    }

    public function dashboard(){
        return view('users.dashboard');
    }

    public function destroy(Agendamento $agendamento)
    {
        // dd($agendamento);
        $agendamento->delete();


        return redirect()->route('user.index')->with('success', 'Agendamento excluído com sucesso!');
    }


    public function logout(Request $request)
    {
        Auth::logout(); // encerra a sessão do usuário

        $request->session()->invalidate(); // invalida a sessão atual
        $request->session()->regenerateToken(); // previne ataques CSRF

        return redirect()->route('user.index'); // volta para a página inicial
    }
}
