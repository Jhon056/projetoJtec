<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <title>Dashboard - JTEC</title>
</head>

<body>
    <header class="header">
        <nav class="navbar">
            <h1 class="logo">JTEC</h1>
            <ul class="nav-links">
                <li><a href="{{ route('user.create') }}">Cadastrar Usuário</a></li>
                <li><a href="{{ route('user.login') }}">Agendar serviço</a></li>
                <li>
                    <a href="https://wa.me/5577991915237?text=Olá,%20gostaria%20de%20agendar%20um%20serviço!"
                        target="_blank">Contato</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <!-- Hero / resumo -->
        <section class="hero">
            <h2 class="hero-title">Bem-vindo(a) à JTEC</h2>
            <p class="hero-text">Aqui você encontrará a melhor experiência gamer!</p>
            <p class="hero-text">Sinta-se à vontade para explorar nossa página e aproveitar nossos serviços em PCs Gamer
                de alta performance.</p>
        </section>

        <!-- Serviços oferecidos -->
        <section class="services">
            <h3 class="section-title">Serviços oferecidos</h3>
            <ul class="services-list">
                <li>
                    <strong>Formatação</strong>
                    <span class="price">A partir de R$100</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Formatamos seu PC ou notebook com ou sem backup. Está incluso WINDOWS 11 PRO
                        + PACOTE OFFICE.</p>
                </li>
                <li>
                    <strong>Montagem de PCs</strong>
                    <span class="price">A partir de R$250</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Montamos seu computador personalizado conforme suas necessidades.</p>
                </li>
                <li>
                    <strong>Manutenção</strong>
                    <span class="price">Valor a avaliar</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Consertamos problemas de hardware e software de forma rápida e segura.</p>
                </li>
                <li>
                    <strong>Limpeza</strong>
                    <span class="price">A partir de R$250</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Limpeza interna de PCs e notebooks para melhorar desempenho e evitar
                        superaquecimento. Está incluso atualização de BIOS + formatação (caso você deseje!)</p>
                </li>
                <li>
                    <strong>Diagnóstico de problemas</strong>
                    <span class="price">Valor a avaliar</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Identificamos falhas em hardware e software com soluções rápidas e precisas.
                    </p>
                </li>
                <li>
                    <strong>Atualização de BIOS</strong>
                    <span class="price">R$120</span>
                    <a href="#" class="toggle-link">Saiba mais</a>
                    <p class="service-info">Atualizamos e configuramos a BIOS do seu computador garantindo estabilidade
                        e compatibilidade.</p>
                </li>
            </ul>
        </section>


        <!-- Porque ir na JTEC -->
        <section class="why-jtec">
            <h2 class="section-title"><em>Por que ir na JTEC?</em></h2>
            <ul class="why-list">
                <li><strong>Qualificação:</strong> Profissional qualificado e experientes pronto para lhe ajudar.</li>
                <li><strong>Atendimento personalizado:</strong> Soluções pensadas para suas necessidades.</li>
                <li><strong>Peças e suporte:</strong> Peças originais e garantia de assistência.</li>
                <li><strong>Preços competitivos:</strong> Orçamentos transparentes e sem surpresas.</li>
                <li><strong>Localização conveniente:</strong> Fácil acesso e estacionamento.</li>
            </ul>
        </section>

        <!-- Usuários recentes -->
        <section class="recent-users">
            <h3 class="section-title">Agendamentos</h3>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Serviço</th>
                        <th>Obervações</th>
                        <th>Data</th>
                        <th>Horário</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agendamentos as $agendamento)
                        <tr>
                            <td>{{ $agendamento->id }}</td>
                            <td>{{ $agendamento->user->name ?? 'Usuário não encontrado' }}</td>
                            <td>{{ $agendamento->servico }}</td>
                            <td>{{ $agendamento->observacoes }}</td>
                            <td>{{ $agendamento->data }}</td>
                            <td>{{ $agendamento->hora }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

    </main>

    <footer class="footer">
        <p>JTEC • Endereço: Rua Itamar de Carvalho, 300 • Telefone: (77) 99191-5237</p>
        <p><a href="#">Suporte</a> | <a href="#">Política de Privacidade</a></p>
    </footer>

    <script src="{{ asset('js/services.js') }}"></script>
</body>

</html>
