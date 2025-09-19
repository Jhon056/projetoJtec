<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JTECFSA</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <h2 class="logo">JTECFSA</h2>
        <nav>
            <ul>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('user.create') }}">Cadastrar</a></li>
                <li><a href="{{ route('user.listarAgendamentos') }}">Agendamentos</a></li>
            </ul>
        </nav>
    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <section class="dashboard">
        <h1 class="title">Bem-vindo à JTECFSA 🚀</h1>

        <p class="slogan">Tecnologia, confiança e inovação para o seu dia a dia.</p>

        <h4>Porque escolher a JTEC?</h4>
        <p class="apresentacaoJTEC">
            Aqui você encontra os melhores serviços voltados à tecnologia,
            especialmente para computadores e notebooks!
        </p>

        <div class="frases-destaque">
            <p>💻 Soluções rápidas e eficazes.</p>
            <p>⚡ Atendimento de qualidade e agilidade.</p>
            <p>🔧 Mais de <strong>100 clientes satisfeitos</strong>!</p>
        </div>

        <span>Serviços disponíveis:</span>
        <ul class="servicos">
            <li>Formatação completa</li>
            <li>Montagem de PCs sob medida</li>
            <li>Upgrades personalizados</li>
            <li>Diagnósticos e reparos</li>
        </ul>

        <span class="call-to-action">
            Agende já o seu serviço clicando 
            <a href="{{ route('user.create') }}">aqui</a>!
        </span>
    </section>
</body>

</html>
