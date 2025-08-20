<?php
// Iniciar a sessão no topo da página
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<?php require_once 'template/head.php'; ?>

<body>

    <!-- Cabeçalho -->

    <?php require_once 'template/header.php'; ?>

    <!-- Conteúdo Principal -->
    <main>
        <!-- Seção de Introdução -->
        <!-- Seção para Postagem de Blog do RH -->
        <?php
        // No topo da sua view, antes de qualquer saída HTML
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        ?>

        <section class="feedback-formulario">
            <div class="container">

                <?php if (!empty($_SESSION['feedback_sucesso'])): ?>
                    <div id="mensagem-sucesso" style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0; text-align: center;">
                        🎉 Obrigado pelo seu feedback! Você será redirecionado para a página inicial em 5 segundos.
                    </div>

                    <script>
                        setTimeout(function() {
                            window.location.href = "<?= URL_BASE ?>";
                        }, 5000);
                    </script>

                    <?php unset($_SESSION['feedback_sucesso']); ?>
                <?php endif; ?>

                <h3>Formulário de Feedback do Projeto</h3>
                <form action="<?= URL_BASE ?>feedback/enviarEmail" method="POST">
                    <div class="form-group">
                        <label for="nome_feedback">Nome:</label>
                        <input type="text" id="nome_feedback" name="nome_feedback">
                    </div>

                    <div class="form-group">
                        <label for="idade_feedback">Idade:</label>
                        <input type="number" id="idade_feedback" name="idade_feedback" required>
                    </div>

                    <div class="form-group">
                        <label for="turma_feedback">Turma:</label>
                        <input type="text" id="turma_feedback" name="turma_feedback" required>
                    </div>

                    <div class="form-group">
                        <label for="gostou_mais_feedback">O que mais gostou?</label>
                        <textarea id="gostou_mais_feedback" name="gostou_mais_feedback"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="sugestao_melhoria_feedback">O que pode ser melhorado?</label>
                        <textarea id="sugestao_melhoria_feedback" name="sugestao_melhoria_feedback"></textarea>
                    </div>

                    <div class="form-group" style="margin-top: 20px;">
                        <label for="clareza_conteudo_feedback" style="font-weight: bold; font-size: 16px;">
                            😊 O conteúdo foi claro para você?
                        </label>
                        <select id="clareza_conteudo_feedback" name="clareza_conteudo_feedback" style="margin-top: 8px; padding: 8px; width: 100%; max-width: 300px;">
                            <option value="Clara">Sim, foi claro!</option>
                            <option value="Pouco clara">Mais ou menos</option>
                            <option value="Confusa">Não, ficou confuso</option>
                        </select>
                    </div>

                    <button type="submit" class="btn">Enviar Feedback</button>
                </form>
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

<style>
    /* Seção geral do formulário de feedback */
    .feedback-formulario {
        background-color: #dff1cd;
        padding: 40px 20px;
        margin-top: 40px;
    }

    .feedback-formulario h3 {
        font-size: 28px;
        color: #224466;
        margin-bottom: 25px;
        text-align: center;
    }

    /* Container centralizado */
    .feedback-formulario .container {
        max-width: 750px;
        margin: 0 auto;
    }

    /* Grupo de formulário */
    .form-group {
        margin-bottom: 20px;
    }

    /* Rótulos */
    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    /* Inputs, selects e textareas */
    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
        background-color: #fff;
        box-sizing: border-box;
        transition: border 0.3s ease;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    /* Foco nos campos */
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #336699;
        outline: none;
    }

    /* Botão de envio */
    .feedback-formulario .btn {
        background-color: #336699;
        color: white;
        padding: 14px 28px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: block;
        margin: 0 auto;
        transition: background-color 0.3s ease;
    }

    .feedback-formulario .btn:hover {
        background-color: #25476a;
    }
</style>

</html>