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
            <p class="hero-text">Sinta-se à vontade para explorar nossa página e aproveitar nossos serviços em PCs Gamer de alta performance.</p>
        </section>

        <!-- Serviços oferecidos -->
        <section class="services">
            <h3 class="section-title">Serviços oferecidos</h3>
            <ul class="services-list">
                <li>Formatação</li>
                <li>Montagem de PCs</li>
                <li>Manutenção</li>
                <li>Limpeza</li>
                <li>Diagnóstico de problemas</li>
                <li>Atualização de BIOS</li>
            </ul>
        </section>

        <!-- Porque ir na JTEC -->
        <section class="why-jtec">
            <h2 class="section-title"><em>Por que ir na JTEC?</em></h2>
            <ul class="why-list">
                <li><strong>Equipe qualificada:</strong> Profissionais experientes prontos para ajudar.</li>
                <li><strong>Atendimento personalizado:</strong> Soluções pensadas para suas necessidades.</li>
                <li><strong>Peças e suporte:</strong> Peças originais e garantia de assistência.</li>
                <li><strong>Preços competitivos:</strong> Orçamentos transparentes e sem surpresas.</li>
                <li><strong>Localização conveniente:</strong> Fácil acesso e estacionamento.</li>
            </ul>
        </section>

        <!-- Usuários recentes -->
        <section class="recent-users">
            <h3 class="section-title">Usuários recentes</h3>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>CPF</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>128</td>
                        <td>Mariana Silva</td>
                        <td>mariana@example.com</td>
                        <td>12345678900</td>
                        <td>2025-09-25</td>
                    </tr>
                    <tr>
                        <td>127</td>
                        <td>Lucas Ferreira</td>
                        <td>lucas@example.com</td>
                        <td>09876543211</td>
                        <td>2025-09-24</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>

    <footer class="footer">
        <p>JTEC • Endereço: Rua Itamar de Carvalho, 300 • Telefone: (77) 99191-5237</p>
        <p><a href="#">Suporte</a> | <a href="#">Política de Privacidade</a></p>
    </footer>
</body>

</html>
