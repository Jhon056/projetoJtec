<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento - JTEC</title>
    <link rel="stylesheet" href="{{ asset('css/agendamento.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">JTEC</div>
        <ul class="nav-links">
            <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('user.create') }}">Cadastrar Usuário</a></li>
            <li><a href="{{ route('agendamento.create') }}">Agendamentos</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit">Sair</button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Conteúdo -->
    <section class="container">
        <h2>Agendamento de Serviço</h2>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('agendamento.store') }}" method="post" class="form-box">
            @csrf
            <label for="servico">Selecione o tipo de serviço:</label>
            <select name="servico" id="servico" required>
                <option value="" disabled selected>-- Escolha uma opção --</option>
                <option value="limpeza">Limpeza</option>
                <option value="montagem">Montagem de PC</option>
                <option value="diagnostico">Diagnóstico de Problema</option>
                <option value="remontagem">Remontagem</option>
                <option value="formatacao">Formatação</option>
                <option value="bios">Atualização de BIOS</option>
            </select>

            <label for="data">Data do agendamento:</label>
            <input type="date" name="data" id="data" required>

            <label for="observacoes">Observações (opcional):</label>
            <textarea name="observacoes" id="observacoes" rows="4" placeholder="Fale mais como é o seu PC ou Notebook..."></textarea>

            <button type="submit" class="btn-submit">Agendar</button>
        </form>
    </section>
</body>
</html>
