<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>

<body>
    {{-- @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label>CPF</label>
        <input type="text" name="cpf" value="{{ old('cpf') }}">

        @error('cpf')
            <div>{{ $message }}</div>
        @enderror

        <label>Senha</label>
        <input type="password" name="password">

        @error('password')
            <div>{{ $message }}</div>
        @enderror

        <button type="submit">Login</button>
    </form>

</body>

</html>
