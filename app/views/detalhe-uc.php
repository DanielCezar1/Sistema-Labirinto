<?php require_once 'template/head.php'; ?>

<body>
  <!-- Cabeçalho -->
  <?php require_once 'template/header.php'; ?>

  <main>
    <!-- Seção de Introdução -->
    <section class="intro">
      <div class="container">
        <div class="icon">
          <h2 style="font-size: 38px;"><?= $detalhe['titulo_uc'] ?></h2>
        </div>
        <div style="margin-bottom: 50px;">
          <?= $detalhe['descricao_uc'] ?>
        </div>
        <div class="video-container">
          <iframe src="<?= $detalhe['link_video_uc'] ?>"
           frameborder="0" allowfullscreen></iframe>


        </div>
        <a style="margin-top: 50px;" href="<?= $detalhe['link_jogo_uc'] ?>" class="btn">Entre no Jogo Interativo</a>
      </div>
    </section>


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

<style>
  footer {
    background-color: #1f4519;
    padding: 18px 0;
    text-align: center;
    margin-top: auto;
    position: fixed;
    bottom: 0;
    width: 100%;
}
</style>