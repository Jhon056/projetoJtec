<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Redefinir senha</title>
</head>

<body>
    <form action="{{ route('user.atualizaSenha', $user->id) }}" method="POST">
        @csrf

        <label>Insira a nova senha:</label>
        <input type="password" name="senhaNova" required>

        <label>Confirme a senha:</label>
        <input type="password" name="confirmacaoSenha" required>

        <button type="submit">Redefinir</button>
    </form>

</body>

</html>
