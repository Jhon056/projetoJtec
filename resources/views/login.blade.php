<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <div class="login-container">
        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="login-form">
            @csrf

            <h2 class="login-title">JTEC - Login</h2>

            <div class="form-group">
                <label for="cpf" class="form-label">CPF</label>
                <input type="text" id="cpf" name="cpf" class="form-input" value="{{ old('cpf') }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <input type="password" id="password" name="password" class="form-input">
            </div>

            <div class="form-group">
                <label>Não possui cadastro? Clique <a href="{{ route('user.create') }}">aqui</a></label>
            </div>
            <a href="{{ route('user.esqueciSenha') }}" class="esqueciSenha">Esqueci a senha</a>
            <button type="submit" class="btn-login">Entrar</button>
        </form>
    </div>

</body>

</html>
