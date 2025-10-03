<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário</title>
</head>

<body>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.store') }}" method="post">
        @csrf

        <label>Nome: </label>
        <input type="text" name="name" placeholder="Nome completo" value="{{ old('name') }}">

        <label>Email: </label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label>CPF: </label>
        <input type="text" name="cpf" placeholder="Somente números" value="{{ old('cpf') }}">

        <label>Telefone: </label>
        <input type="text" name="telefone" placeholder="Telefone com DDD" value="{{ old('telefone') }}">

        <label>Senha: </label>
        <input type="password" name="password" placeholder="Mínimo 8 caracteres">

        <label>Confirme a senha: </label>
        <input type="password" name="password_confirmation" placeholder="Mínimo 8 caracteres">

        <button type="submit">Cadastrar</button>

        <button type="button" onclick="window.location='{{ route('user.esqueciSenha') }}'">Esqueci a senha</button>
    </form>

</body>

</html>
