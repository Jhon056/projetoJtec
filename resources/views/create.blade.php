<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário - JTEC</title>
    <link rel="stylesheet" href="{{ asset('css/cadastro.css') }}">
</head>

<body>

    <div class="register-container">
        {{-- Mensagens de erro --}}
        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulário de Cadastro --}}
        <form action="{{ route('user.store') }}" method="post" class="register-form">
            @csrf

            <h2 class="register-title">Cadastrar Usuário</h2>

            <div class="form-group">
                <label for="name" class="form-label">Nome:</label>
                <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="cpf" class="form-label">CPF:</label>
                <input type="text" id="cpf" name="cpf" class="form-input" placeholder="Somente números" value="{{ old('cpf') }}">
            </div>

            <div class="form-group">
                <label for="telefone" class="form-label">Telefone:</label>
                <input type="text" id="telefone" name="telefone" class="form-input" placeholder="Telefone com DDD" value="{{ old('telefone') }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha:</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Mínimo 8 caracteres">
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirme a senha:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Mínimo 8 caracteres">
            </div>

            <button type="submit" class="btn-submit">Cadastrar</button>
        </form>
    </div>

</body>

</html>
