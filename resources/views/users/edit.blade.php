<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="{{route('user.index')}}">Listar</a><br>
    <a href="{{route('user.show', ['user' => $user->id])}}">Visualizar</a><br>
    <h2>Editar Usuário</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: #f00;">
                {{ $error }}
            </p>
        @endforeach
    @endif

    <form action="{{ route('user.update', ['user'=>$user->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome: </label>                                         {{-- //Pega o nome antigo ou o que ja estava salvo no banco $user->name --}}
        <input type="text" name="nome" placeholder="Nome completo" value="{{ old('name'), $user->name }}">
        <br><br>

        <label>Email: </label>
        <input type="email" name="email" placeholder="Insira seu Email" value="{{ old('email'), $user->email }}">
        <br><br>

        <label>Senha: </label>
        <input type="password" name="senha" placeholder="Minímo 8 caracteres" value="{{ old('senha') }}">

        <br><br>
        <input type="submit" value="Salvar">
    </form>
    
</body>
</html>