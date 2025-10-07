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
            <ul class="links">
                <li><a href="{{ route('user.create') }}">Cadastrar Usuário</a></li>
                <li><a href="{{ route('user.login') }}">Agendar serviço</a></li>
                <li>
                    <a href="https://wa.me/5577991915237?text=Olá,%20gostaria%20de%20agendar%20um%20serviço!"
                        target="_blank">Contato</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="principal">
        <!-- Hero / resumo -->
        <section class="hero">
            <h2 class="titulo1">Bem-vindo(a) à JTEC</h2>
            <h4 class="text">Aqui você encontrará a melhor experiência gamer!</h4>
            <p class="text">Sinta-se à vontade para explorar nossa página e aproveitar nossos serviços em PCs Gamer
                de alta performance.</p>
        </section>

        <!-- Serviços oferecidos -->
        <section class="services">
            <h3 class="section-title">Serviços oferecidos</h3>
            <ul class="motivoIda">
                <li>
                    <strong>Formatação</strong>
                    <span class="valor">A partir de R$100</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Formatamos seu PC ou notebook com ou sem backup. Está incluso WINDOWS 11 PRO
                        + PACOTE OFFICE.</p>
                </li>
                <li>
                    <strong>Montagem de PCs</strong>
                    <span class="valor">A partir de R$250</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Montamos seu computador personalizado conforme suas necessidades. O valor
                        pode mudar de acordo com o modelo do gabinete</p>
                </li>
                <li>
                    <strong>Manutenção</strong>
                    <span class="valor">Valor a avaliar</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Consertamos problemas de hardware e software de forma rápida e segura.</p>
                </li>
                <li>
                    <strong>Limpeza</strong>
                    <span class="valor">A partir de R$250</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Limpeza interna de PCs e notebooks para melhorar desempenho e evitar
                        superaquecimento. Está incluso atualização de BIOS + formatação (caso você deseje!)</p>
                </li>
                <li>
                    <strong>Diagnóstico de problemas</strong>
                    <span class="valor">Valor a avaliar</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Identificamos falhas em hardware e software com soluções rápidas e precisas.
                    </p>
                </li>
                <li>
                    <strong>Atualização de BIOS</strong>
                    <span class="valor">R$120</span>
                    <a href="#" class="saibaMais">Saiba mais</a>
                    <p class="informacoes">Atualizamos e configuramos a BIOS do seu computador garantindo estabilidade
                        e compatibilidade.</p>
                </li>
            </ul>
        </section>


        <!-- Porque ir na JTEC -->
        <section class="why-jtec">
            <h2 class="section-title"><em>Por que ir na JTEC?</em></h2>
            <ul class="porqueIr">
                <li><strong>Qualificação:</strong> Profissional qualificado e experiente pronto para lhe ajudar.</li>
                <li><strong>Atendimento personalizado:</strong> Soluções pensadas para suas necessidades.</li>
                <li><strong>Peças e suporte:</strong> Peças originais e garantia de assistência.</li>
                <li><strong>Preços competitivos:</strong> Orçamentos transparentes e sem surpresas.</li>
            </ul>
        </section>

        <!-- Usuários recentes -->
        <section>
            <h3 class="titulo_agendamento">Agendamentos</h3>
            <table class="tabela_agendamento">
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

    <script src="{{ asset('js/services.js') }}"></script> {{-- aqui é um java script para o SAIBA MAIS --}}
</body>

</html>
