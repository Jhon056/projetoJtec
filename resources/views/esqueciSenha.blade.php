<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de senha</title>
</head>

<body>
    <form action={{ route('user.esqueciSenhaStore') }} method="post">
        @csrf
        <label>Insira seu CPF:</label>
        <input type="text" name="cpf">

        <label>Insira o E-mail cadastrado:</label>
        <input type="email" name="email">

        <button type="submit">Continuar</button>

    </form>
</body>

</html>
