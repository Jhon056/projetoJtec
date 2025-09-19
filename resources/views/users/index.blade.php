<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JTECFSA</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>
    <header class="navbar">
        <div class="logo">JTEC</div>
        <nav>
            <ul>
                <li><a href="{{ route('user.create') }}">Cadastrar usuário</a></li>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('user.dashboard') }}">Página inicial</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Lista de agendamentos</h2>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @foreach ($agendamentos as $agendamento)
            <div class="agendamento">
                ID: {{ $agendamento->id }} <br>
                Nome: {{ $agendamento->user->name }} <br>
                Serviço: {{ $agendamento->servico }} <br>
                Observações: {{ $agendamento->observacoes }} <br>
                Data: {{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }} <br>

                {{-- Form de excluir --}}
                {{-- <form action="{{ route('user.destroy', ['agendamento' => $agendamento->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir esse agendamento?')">Excluir</button>
                </form> --}}
            </div>
        @endforeach
    </div>
</body>

</html>
