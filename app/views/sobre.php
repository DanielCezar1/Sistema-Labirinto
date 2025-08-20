<?php require_once 'template/head.php'; ?>
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dff1cd 0%, #c8e6b3 50%, #b3db9c 100%);
            color: #1f4519;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(31, 69, 25, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(46, 106, 40, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Container central */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

    

        /* Main Content */
        main {
            margin-top: 100px;
            flex: 1;
        }

        /* Hero Section */
        .hero-sobre {
            text-align: center;
            padding: 60px 0;
            position: relative;
            background: linear-gradient(135deg, rgba(31, 69, 25, 0.03) 0%, rgba(46, 106, 40, 0.05) 100%);
        }

        .hero-sobre h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1f4519;
            text-shadow: 0 2px 10px rgba(31, 69, 25, 0.1);
        }

        .hero-sobre p {
            font-size: 20px;
            color: #394f21;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Content Sections */
        .content-section {
            padding: 60px 0;
            position: relative;
        }

        .content-section:nth-child(even) {
            background: rgba(31, 69, 25, 0.02);
        }

        .section-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            margin-bottom: 40px;
        }

        .section-content.reverse {
            direction: rtl;
        }

        .section-content.reverse>* {
            direction: ltr;
        }

        .text-content h2 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #1f4519;
            position: relative;
        }

        .text-content h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #1f4519, #2e6a28);
            border-radius: 2px;
        }

        .text-content p {
            font-size: 16px;
            color: #394f21;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .text-content .highlight {
            background: linear-gradient(120deg, rgba(31, 69, 25, 0.1) 0%, rgba(46, 106, 40, 0.08) 100%);
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid #1f4519;
            margin: 25px 0;
        }

        .image-content {
            position: relative;
        }

        .image-content img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(31, 69, 25, 0.2);
            transition: transform 0.3s ease;
        }

        .image-content img:hover {
            transform: scale(1.02);
        }

        /* Cards Section */
        .cards-section {
            padding: 80px 0;
            background: rgba(31, 69, 25, 0.02);
        }

        .cards-section h2 {
            text-align: center;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 50px;
            color: #1f4519;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            border: 1px solid rgba(31, 69, 25, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(31, 69, 25, 0.05), transparent);
            transition: left 0.5s;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(31, 69, 25, 0.15);
            background: rgba(255, 255, 255, 0.9);
        }

        .card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1f4519 0%, #2e6a28 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 36px;
            color: white;
            box-shadow: 0 8px 20px rgba(31, 69, 25, 0.3);
        }

        .card h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1f4519;
        }

        .card p {
            color: #394f21;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            text-align: center;
            background: linear-gradient(135deg, rgba(31, 69, 25, 0.05) 0%, rgba(46, 106, 40, 0.08) 100%);
        }

        .cta-section h2 {
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1f4519;
        }

        .cta-section p {
            font-size: 18px;
            color: #394f21;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 40px;
        }

        .btn {
            background: linear-gradient(135deg, #1f4519 0%, #2e6a28 100%);
            color: #fff;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(31, 69, 25, 0.3);
            font-size: 16px;
            border: none;
            cursor: pointer;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            background: linear-gradient(135deg, #2e6a28 0%, #3a7c34 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(31, 69, 25, 0.4);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1f4519 0%, #2e6a28 100%);
            padding: 10px 0;
            text-align: center;
            margin-top: auto;
            position: relative;
        }

        footer .social {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        footer .social a {
            display: inline-block;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        footer .social a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px) scale(1.1);
        }

        footer .social img {
            width: 24px;
            height: 24px;
            filter: brightness(0) invert(1);
        }

        /* Scroll Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsividade */
        @media (max-width: 900px) {
            .container {
                padding: 0 10px;
            }

            header .container {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .menu-toggle {
                display: flex;
                position: absolute;
                top: 20px;
                right: 20px;
            }

            nav ul {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100vw;
                background: rgba(223, 241, 205, 0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                padding: 0;
                box-shadow: 0 8px 24px rgba(31, 69, 25, 0.15);
                z-index: 1000;
            }

            nav ul.active {
                display: flex;
            }

            nav ul li {
                width: 100%;
                border-bottom: 1px solid rgba(31, 69, 25, 0.1);
            }

            nav ul li:last-child {
                border-bottom: none;
            }

            nav ul li a {
                display: block;
                width: 100%;
                padding: 18px 24px;
                font-size: 110%;
                border-radius: 0;
            }

            .logo img {
                width: 160px;
            }

            .section-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-sobre h1 {
                font-size: 32px;
            }

            .hero-sobre p {
                font-size: 18px;
            }

            .text-content h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 700px) {
            .hero-sobre {
                padding: 40px 0;
            }

            .hero-sobre h1 {
                font-size: 28px;
            }

            .hero-sobre p {
                font-size: 16px;
            }

            .content-section {
                padding: 40px 0;
            }

            .text-content h2 {
                font-size: 24px;
            }

            .cards-section {
                padding: 60px 0;
            }

            .cards-section h2 {
                font-size: 28px;
            }

            .card {
                padding: 30px 20px;
            }

            .cta-section {
                padding: 60px 0;
            }

            .cta-section h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 500px) {
            .logo img {
                width: 110px;
            }

            .hero-sobre h1 {
                font-size: 24px;
            }

            .hero-sobre p {
                font-size: 15px;
            }

            .btn {
                width: 100%;
                padding: 14px 0;
                font-size: 16px;
            }

            .container {
                padding: 0 15px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Cabeçalho -->

    <?php require_once 'template/header.php'; ?>

    <!-- Conteúdo Principal -->
    <main>
        <!-- Hero Section -->
        <!-- Hero Section -->
        <section class="hero-sobre">
            <div class="container">
                <h1 class="fade-in">Sobre o Labirinto</h1>
                <p class="fade-in">Somos mapeadores de propósito dedicados a ajudar você a descobrir seu caminho profissional e pessoal através de uma jornada de autoconhecimento.</p>
            </div>
        </section>

        <!-- Sobre Nós -->
        <section class="content-section">
            <div class="container">
                <div class="section-content fade-in">
                    <div class="text-content">

                    <div>
                        <h2>Sobre Nós</h2>
                        <p>O Projeto Labirinto nasceu para ser um ponto de apoio no meio da confusão que muitos jovens enfrentam ao buscar seu propósito. Mais do que um nome, somos uma iniciativa que entende que se perder faz parte do processo de se encontrar.</p>
                        <p>Acreditamos que cada pessoa tem algo único dentro de si — e que, com o direcionamento certo, é possível transformar dúvidas em movimento, e inseguranças em autoconhecimento. Nosso papel é ajudar a mapear caminhos, fortalecer identidades e promover conexões verdadeiras com quem está em busca de mais sentido na vida pessoal, profissional e emocional.</p>
                        <p>Com uma linguagem leve, humana e acessível, construímos um espaço onde perguntas são bem-vindas, histórias são valorizadas e ninguém precisa caminhar sozinho.</p>
                    </div>

                    <div>

                        
                        <div class="highlight">
                            <p><strong>Missão:</strong> Ajudar os jovens profissionais a descobrir seu propósito e alcançar seu potencial no mercado de trabalho.</p>
                        </div>
                        <div class="highlight">
                            <p><strong>Visão:</strong> Ser um programa em desenvolvimento profissional para jovens talentos, ajudando a criar uma geração de profissionais engajados, motivados e preparados para o sucesso.</p>
                        </div>
                        <div class="highlight">
                            <p><strong>Valores:</strong> O Labirinto: Mapeadores de Propósito visa não apenas atender às necessidades corporativas, mas também contribuir para o crescimento pessoal e a realização profissional dos jovens, promovendo uma jornada mais consciente e sustentável para todos os envolvidos.</p>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Nossa História -->
        <section class="content-section">
            <div class="container">
                <div class="section-content fade-in">
                    <div class="text-content">
                        <h2>Nossa História</h2>
                        <p>O Labirinto nasceu da compreensão de que encontrar nosso propósito na vida profissional é uma das jornadas mais importantes e desafiadoras que enfrentamos. Como um labirinto, esse caminho pode parecer complexo, mas cada curva nos ensina algo valioso sobre nós mesmos.</p>

                        <div class="highlight">
                            <p><strong>Nossa missão:</strong> Transformar a busca por propósito em uma jornada estruturada, clara e enriquecedora, onde cada pessoa pode descobrir suas verdadeiras paixões e talentos.</p>
                        </div>

                        <p>Desenvolvemos uma metodologia única que combina autoconhecimento, planejamento estratégico e ação prática para ajudar nossos usuários a construírem carreiras mais significativas e alinhadas com seus valores pessoais.</p>
                    </div>
                    <div class="image-content">
                        <img src="assets/img/historia.jpg" alt="Nossa História" style="background: linear-gradient(135deg, #dff1cd, #c8e6b3); min-height: 300px; display: flex; align-items: center; justify-content: center; color: #1f4519; font-size: 18px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Nossa Metodologia -->
        <section class="content-section">
            <div class="container">
                <div class="section-content reverse fade-in">
                    <div class="text-content">
                        <h2>Nossa Metodologia</h2>
                        <p>Desenvolvemos um sistema de 10 Unidades de Construção (UC) que guiam você através de um processo estruturado de descoberta pessoal e profissional. Cada unidade foi cuidadosamente elaborada para explorar diferentes aspectos da sua personalidade, habilidades e aspirações.</p>

                        <p>Nossa abordagem combina:</p>
                        <ul style="margin: 20px 0; padding-left: 20px;">
                            <li style="margin-bottom: 10px; color: #394f21;">Exercícios de autoconhecimento profundo</li>
                            <li style="margin-bottom: 10px; color: #394f21;">Análise de competências e potenciais</li>
                            <li style="margin-bottom: 10px; color: #394f21;">Planejamento estratégico de carreira</li>
                            <li style="margin-bottom: 10px; color: #394f21;">Ferramentas práticas de implementação</li>
                        </ul>

                        <div class="highlight">
                            <p>Cada UC é projetada para ser uma peça fundamental na construção do seu plano de propósito, funcionando de forma integrada para criar uma visão completa do seu potencial.</p>
                        </div>
                    </div>
                    <div class="image-content">
                        <img src="assets/img/metodologia.jpg" alt="Nossa Metodologia" style="background: linear-gradient(135deg, #c8e6b3, #b3db9c); min-height: 300px; display: flex; align-items: center; justify-content: center; color: #1f4519; font-size: 18px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Cards dos Valores -->
        <section class="cards-section">
            <div class="container">
                <h2 class="fade-in">Nossos Valores</h2>
                <div class="cards-grid">
                    <div class="card fade-in">
                        <div class="card-icon">🎯</div>
                        <h3>Propósito</h3>
                        <p>Acreditamos que cada pessoa tem um propósito único e nosso papel é ajudar a descobri-lo e vivê-lo plenamente.</p>
                    </div>

                    <div class="card fade-in">
                        <div class="card-icon">🗺️</div>
                        <h3>Orientação</h3>
                        <p>Fornecemos direcionamento claro e estruturado para que você possa navegar sua jornada com confiança.</p>
                    </div>

                    <div class="card fade-in">
                        <div class="card-icon">🌱</div>
                        <h3>Crescimento</h3>
                        <p>Promovemos o desenvolvimento contínuo, tanto pessoal quanto profissional, respeitando o ritmo de cada indivíduo.</p>
                    </div>

                    <div class="card fade-in">
                        <div class="card-icon">🤝</div>
                        <h3>Parceria</h3>
                        <p>Construímos uma relação de confiança e apoio mútuo ao longo de toda a jornada de descoberta.</p>
                    </div>

                    <div class="card fade-in">
                        <div class="card-icon">✨</div>
                        <h3>Transformação</h3>
                        <p>Facilitamos mudanças positivas e duradouras que impactam todas as áreas da vida dos nossos usuários.</p>
                    </div>

                    <div class="card fade-in">
                        <div class="card-icon">🎨</div>
                        <h3>Criatividade</h3>
                        <p>Incentivamos soluções inovadoras e pensamento criativo para superar desafios e alcançar objetivos.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nossa Visão -->
        <section class="content-section">
            <div class="container">
                <div class="section-content fade-in">
                    <div class="text-content">
                        <h2>Nossa Visão de Futuro</h2>
                        <p>Imaginamos um mundo onde cada pessoa vive alinhada com seu propósito, contribuindo de forma significativa para a sociedade enquanto encontra realização pessoal em sua jornada profissional.</p>

                        <p>Trabalhamos para criar uma comunidade de indivíduos empoderados, que descobriram seus talentos únicos e os utilizam para fazer a diferença no mundo, seja em pequenas ações cotidianas ou em grandes transformações sociais.</p>

                        <div class="highlight">
                            <p><strong>Nosso compromisso:</strong> Continuar evoluindo nossas metodologias e ferramentas para oferecer sempre a melhor experiência de descoberta de propósito, adaptando-nos às necessidades de um mundo em constante transformação.</p>
                        </div>
                    </div>
                    <div class="image-content">
                        <img src="assets/img/visao.jpg" alt="Nossa Visão" style="background: linear-gradient(135deg, #b3db9c, #9fcf85); min-height: 300px; display: flex; align-items: center; justify-content: center; color: #1f4519; font-size: 18px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta-section">
            <div class="container fade-in">
                <h2>Pronto para Iniciar sua Jornada?</h2>
                <p>Junte-se a milhares de pessoas que já descobriram seu propósito através das nossas Unidades de Construção. Sua transformação começa agora!</p>
                <a href="https://recrut.my.canva.site/dagmi-9zczw" class="btn" target="_blank">Começar Agora</a>
            </div>
        </section>
    </main>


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

        // Scroll Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>