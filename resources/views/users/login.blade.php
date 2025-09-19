<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JTEC</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <nav class="navbar">
        <div class="logo">JTEC</div>
        <div class="nav-links">
            <a href="{{ route('user.dashboard') }}">Tela de Início</a>
        </div>
    </nav>

    <div class="form-container">
        <form action="{{ route('user.authenticate') }}" method="post">
            @csrf
            <h2>Login</h2>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <input type="submit" value="Login">
        </form>
    </div>
</body>

</html>
