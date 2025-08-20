<?php require_once 'template/head.php'; ?>
<body>

    <!-- Cabeçalho -->
    <?php require_once 'template/header.php'; ?>

    <!-- Conteúdo Principal -->
    <main>
        <!-- Seção de Introdução -->
        <section class="intro">
            <div class="container">
                <div class="icon">
                    <img style="margin-bottom: 20px;" src="<?= URL_BASE?>assets/img/logosemtexto.png" alt="Ícone Labirinto">
                </div>
                <h2>Encontre seu propósito profissional</h2>
                <p>Descubra seu caminho e potencialize sua carreira com a gente.</p>

                <a href="https://recrut.my.canva.site/dagmi-9zczw   " data-lightbox="iframe" data-title="Exemplo">
                    <button class="btn">
                        Criador de Plano
                    </button>
                </a>


            </div>
        </section>



        <!-- Seção das Unidades -->
        <section class="unidades">
            <div class="container">
                <h3>Unidades de Construção de Propósito</h3>
                <div class="botoes-unidades">
                    <a href="<?= URL_BASE?>uc/detalhe/uc1">
                        <button>UC1</button>
                    </a>
                    <a href="<?= URL_BASE?>uc/detalhe/uc2">
                        <button>UC2</button>
                    </a>
                    <a href="<?= URL_BASE?>uc/detalhe/uc3">
                        <button>UC3</button>
                    </a>
                    <a href="<?= URL_BASE?>uc/detalhe/uc4">
                        <button>UC4</button>
                    </a>
                    <a href="<?= URL_BASE?>uc/detalhe/uc5">
                        <button>UC5</button>
                    </a>
                    <a href="<?= URL_BASE?>uc/detalhe/uc6">
                        <button>UC6</button>
                    </a>
                </div>
                <div class="botoes-unidades">
                    <a href="<?= URL_BASE?>uc/detalhe/uc7">
                        <button>UC7</button>
                    </a> <a href="<?= URL_BASE?>uc/detalhe/uc8">
                        <button>UC8</button>
                    </a> <a href="<?= URL_BASE?>uc/detalhe/uc9">
                        <button>UC9</button>
                    </a> <a href="<?= URL_BASE?>uc/detalhe/uc10">
                        <button>UC10</button>
                    </a>
                </div>
                <p>Criado para quem busca clareza no seu caminho</p>
            </div>
        </section>

        
    </main>

    <!-- Rodapé -->
    <?php require_once 'template/footer.php'; ?>
</body>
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

</html>