<?php require_once 'template/head.php'; ?>

<body>
    <?php require_once 'template/header.php'; ?>
    </header>

    <main class="main-content">
        <div class="page-title">
            <h2>Dicas RH</h2>
            <p>Acompanhe as últimas atualizações e novidades da comunidade!</p>
        </div>

        <div class="notifications-container">
            <!-- Dica 1 -->
            <div class="notification-card">
                <div class="notification-header">
                    <h3 class="notification-subject">Dica sobre Recrutamento e Seleção</h3>
                    <span class="notification-date">15/12/2024</span>
                </div>
                <p class="notification-content">
                    Para tornar o processo de recrutamento mais eficiente, utilize testes comportamentais e entrevistas por competências.
                    Essas práticas ajudam a identificar candidatos alinhados à cultura da empresa e com potencial de crescimento.
                </p>
            </div>

            <!-- Dica 2 -->
            <div class="notification-card">
                <div class="notification-header">
                    <h3 class="notification-subject">Dica sobre Avaliação de Desempenho</h3>
                    <span class="notification-date">14/12/2024</span>
                </div>
                <p class="notification-content">
                    Estabeleça metas claras e utilize feedback contínuo como parte da avaliação de desempenho.
                    Ferramentas como 9Box, OKRs e avaliações 360º podem trazer ótimos resultados.
                </p>
            </div>

            <!-- Dica 3 -->
            <div class="notification-card">
                <div class="notification-header">
                    <h3 class="notification-subject">Dica sobre Treinamento e Desenvolvimento</h3>
                    <span class="notification-date">13/12/2024</span>
                </div>
                <p class="notification-content">
                    Invista em trilhas de aprendizagem personalizadas e plataformas EAD para capacitação contínua.
                    Ofereça treinamentos voltados tanto para habilidades técnicas quanto comportamentais.
                </p>
            </div>

            <!-- Dica 4 -->
            <div class="notification-card">
                <div class="notification-header">
                    <h3 class="notification-subject">Dica sobre Clima Organizacional</h3>
                    <span class="notification-date">12/12/2024</span>
                </div>
                <p class="notification-content">
                    Realize pesquisas de clima regularmente e incentive o diálogo aberto.
                    A escuta ativa e ações baseadas nos resultados aumentam o engajamento e a satisfação dos colaboradores.
                </p>
            </div>

            <!-- Dica 5 -->
<div class="notification-card">
    <div class="notification-header">
        <h3 class="notification-subject">Dica sobre Onboarding de Novos Colaboradores</h3>
        <span class="notification-date">11/12/2024</span>
    </div>
    <p class="notification-content">
        Um bom processo de onboarding melhora a integração e reduz a rotatividade. 
        Forneça um manual do colaborador, promova apresentações entre equipes e defina um mentor de apoio para os primeiros dias.
    </p>
</div>

<!-- Dica 6 -->
<div class="notification-card">
    <div class="notification-header">
        <h3 class="notification-subject">Dica sobre Gestão de Conflitos</h3>
        <span class="notification-date">10/12/2024</span>
    </div>
    <p class="notification-content">
        Promova uma cultura de comunicação aberta e respeitosa. Em casos de conflito, atue como mediador e incentive a empatia. 
        Treinamentos em inteligência emocional também são muito eficazes.
    </p>
</div>

<!-- Dica 7 -->
<div class="notification-card">
    <div class="notification-header">
        <h3 class="notification-subject">Dica sobre Diversidade e Inclusão</h3>
        <span class="notification-date">09/12/2024</span>
    </div>
    <p class="notification-content">
        Valorize a diversidade no ambiente de trabalho criando políticas inclusivas e promovendo ações de conscientização. 
        Times diversos são mais criativos e inovadores.
    </p>
</div>

<!-- Dica 8 -->
<div class="notification-card">
    <div class="notification-header">
        <h3 class="notification-subject">Dica sobre Benefícios Corporativos</h3>
        <span class="notification-date">08/12/2024</span>
    </div>
    <p class="notification-content">
        Oferecer benefícios flexíveis e personalizados, como vale home office ou programas de bem-estar, aumenta a satisfação dos colaboradores 
        e fortalece a marca empregadora.
    </p>
</div>

        </div>

    </main>

    <?php require_once 'template/footer.php'; ?>

</body>

</html>

<style>
    .main-content {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .page-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-title h2 {
        color: var(--text-dark);
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .page-title p {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    .notifications-container {
        display: grid;
        gap: 20px;
        max-width: 800px;
        margin: 0 auto;
    }

    .notification-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-left: 5px solid var(--accent-green);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .notification-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .notification-subject {
        color: var(--text-dark);
        font-size: 1.3rem;
        font-weight: bold;
        margin: 0;
    }

    .notification-date {
        color: var(--text-light);
        font-size: 0.9rem;
        background: var(--light-green);
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
    }

    .notification-content {
        color: var(--text-light);
        font-size: 1rem;
        line-height: 1.6;
        margin: 0;
    }

    .footer {
        background: var(--primary-green);
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 60px;
    }

    .footer p {
        margin: 0;
        font-size: 0.9rem;
    }

    .footer a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .footer a:hover {
        text-decoration: underline;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        font-size: 1rem;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 15px;
        }

        .nav-menu {
            gap: 20px;
        }

        .page-title h2 {
            font-size: 2rem;
        }

        .notification-card {
            padding: 20px;
        }

        .notification-header {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
<script>
    // Menu responsivo
    const menuToggle = document.getElementById('menu-toggle');
    const navList = document.getElementById('nav-list');

    menuToggle.addEventListener('click', () => {
        navList.classList.toggle('active');
        menuToggle.classList.toggle('active');
    });

    menuToggle.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            navList.classList.toggle('active');
            menuToggle.classList.toggle('active');
        }
    });

    // Fechar menu ao clicar em um link
    navList.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 900) {
                navList.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
    });
</script>