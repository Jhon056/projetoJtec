<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
    <title>Cadastro</title>
</head>
<body>

    <!-- Navbar fixa no topo -->
    <header class="navbar">
        <div class="logo">JTEC</div>
        <nav>
            <ul>
                <li><a href="{{ route('user.listarAgendamentos') }}">Listar agendamentos</a></li>
            </ul>
        </nav>
    </header>

    <!-- Container do formulário -->
    <div class="form-container">
        <h2>Cadastrar usuário</h2>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <p class="error-message">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('user.store') }}" method="post">
            @csrf

            <label>Nome:</label>
            <input type="text" name="nome" placeholder="Nome completo" value="{{ old('nome') }}">

            <label>Email:</label>
            <input type="email" name="email" placeholder="Insira seu Email" value="{{ old('email') }}">

            <label>Senha:</label>
            <input type="password" name="senha" placeholder="Mínimo 8 caracteres" value="{{ old('senha') }}">

            <input type="submit" value="Cadastrar">

            <div class="instructions">
                <h4>Caso não tenha cadastro, faça um antes!</h4>
                <h4>Caso já tenha cadastro, clique <a href="{{ route('login') }}">aqui</a>!</h4>
            </div>
        </form>
    </div>

</body>
</html>
