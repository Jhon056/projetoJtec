<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/agendamento.css') }}">
    <title>Agendamento - JTEC</title>
</head>

<body>
    <header>
        <nav>
            <div class="nav-left">
                <h1>JTEC</h1>
            </div>
            <ul>
                <li><a href="{{ route('user.create') }}">Cadastrar Usuário</a></li>
                <li><a href="#">Agendamentos</a></li>
                <li>
                    <a href="https://wa.me/5577991915237?text=Olá,%20gostaria%20de%20agendar%20um%20serviço!"
                        target="_blank">
                        Contato
                    </a>
                </li>
                <li><a href="{{ route('user.index') }}" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @auth
            <p class="greeting">Olá, {{ auth()->user()->name }}!</p>
        @endauth

        <section class="agendamento-section">
            <h2 class="agendamento-title">Formulário de Agendamento</h2>

            <form action="{{ route('agendamento.store') }}" method="post" class="agendamento-form">
                @csrf

                <!-- Telefone -->
                <div class="form-group">
                    <label for="telefone">Telefone:</label>
                    <input type="text" id="telefone" name="telefone" class="form-input" required
                        value="{{ old('telefone') }}">
                </div>

                <!-- Serviço -->
                <div class="form-group">
                    <label for="servico">Serviço:</label>
                    <select id="servico" name="servico" class="form-select" required>
                        <option value="">Selecione...</option>
                        <option value="Formatação">Formatação</option>
                        <option value="Montagem">Montagem de PCs</option>
                        <option value="Manutencao">Manutenção</option>
                        <option value="Limpeza">Limpeza</option>
                        <option value="Diagnóstico">Diagnóstico de problemas</option>
                        <option value="Bios">Atualização de BIOS</option>
                    </select>
                </div>

                <!-- Data -->
                <div class="form-group">
                    <label for="data">Data do atendimento:</label>
                    <input type="date" id="data" name="data" class="form-input" required>
                </div>

                <!-- Hora -->
                <div class="form-group">
                    <label for="hora">Horário:</label>
                    <input type="time" id="hora" name="hora" class="form-input" required>
                </div>

                <!-- Observações -->
                <div class="form-group">
                    <label for="observacoes">Observações:</label>
                    <textarea id="observacoes" name="observacoes" class="form-textarea" required
                        placeholder="Nos conte qual a configuração/modelo do seu PC ou NOTEBOOK">{{ old('observacoes') }}</textarea>

                </div>

                <!-- Botões -->
                <div class="form-buttons">
                    <button type="submit" class="btn-submit">Agendar</button>
                    <button type="reset" class="btn-reset">Limpar</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>JTEC • Endereço: Rua Itamar de Carvalho, 300 • Telefone: (77) 99191-5237</p>
        <p><a href="#">Suporte</a> | <a href="#">Política de Privacidade</a></p>
    </footer>
</body>

</html>
