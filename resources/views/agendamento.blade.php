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
                <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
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
                <!-- Nome -->
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" class="form-input" value="{{ old('nome') }}">
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}">
                </div>

                <!-- Telefone -->
                <div class="form-group">
                    <label for="telefone">Telefone:</label>
                    <input type="text" id="telefone" name="telefone" class="form-input"
                        value="{{ old('telefone') }}">
                </div>

                <!-- Confirmação de contato -->
                <div class="form-group">
                    <label>Deseja ser contatado por:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="contato_tipo" value="whatsapp" checked> WhatsApp</label>
                        <label><input type="radio" name="contato_tipo" value="email"> Email</label>
                    </div>
                </div>

                <!-- Serviço -->
                <div class="form-group">
                    <label for="servico">Serviço:</label>
                    <select id="servico" name="servico" class="form-select">
                        <option value="">Selecione...</option>
                        <option value="formatacao">Formatação</option>
                        <option value="montagem">Montagem de PCs</option>
                        <option value="manutencao">Manutenção</option>
                        <option value="limpeza">Limpeza</option>
                        <option value="diagnostico">Diagnóstico de problemas</option>
                        <option value="bios">Atualização de BIOS</option>
                    </select>
                </div>

                <!-- Data -->
                <div class="form-group">
                    <label for="data">Data do atendimento:</label>
                    <input type="date" id="data" name="data" class="form-input">
                </div>

                <!-- Hora -->
                <div class="form-group">
                    <label for="hora">Horário:</label>
                    <input type="time" id="hora" name="hora" class="form-input">
                </div>

                <!-- Observações -->
                <div class="form-group">
                    <label for="observacoes">Observações:</label>
                    <textarea id="observacoes" name="observacoes" class="form-textarea">{{ old('observacoes') }}</textarea>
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
