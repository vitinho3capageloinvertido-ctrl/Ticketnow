<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Saque efetuado - TicketNow</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head>

<body>
  <main class="page">
    <header class="header">
      <img class="logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow"
        onclick="window.location.href='index.php'" style="cursor:pointer">
      <nav class="nav" aria-label="Navegação principal">
        <a class="nav-link" href="index.php">Eventos</a>
        <details class="nav-categories">
          <summary class="nav-link" aria-label="Escolher categoria de evento">Categorias<span class="nav-chevron" aria-hidden="true"></span></summary>
          <div class="nav-category-menu" aria-label="Categorias de eventos">
            <a href="index.php#categorias" data-category="all">Todos os eventos</a>
          <a href="index.php?categoria=Funk#categorias" data-category="Funk">Funk</a>
          <a href="index.php?categoria=Pagode#categorias" data-category="Pagode">Pagode</a>
          <a href="index.php?categoria=Sertanejo#categorias" data-category="Sertanejo">Sertanejo</a>
          <a href="index.php?categoria=Rap%20e%20Trap#categorias" data-category="Rap e Trap">Rap e Trap</a>
          <a href="index.php?categoria=Pop#categorias" data-category="Pop">Pop</a>
          <a href="index.php?categoria=Forr%C3%B3#categorias" data-category="Forró">Forró</a>
          <a href="index.php?categoria=Eletr%C3%B4nica#categorias" data-category="Eletrônica">Eletrônica</a>
          <a href="index.php?categoria=Samba#categorias" data-category="Samba">Samba</a>
          <a href="index.php?categoria=Rock#categorias" data-category="Rock">Rock</a>
          <a href="index.php?categoria=Com%C3%A9dia#categorias" data-category="Comédia">Comédia</a>
          <a href="index.php?categoria=Shows#categorias" data-category="Shows">Shows</a>
          <a href="index.php?categoria=Outros#categorias" data-category="Outros">Outros</a>
          </div>
        </details>
        <a class="nav-link" href="sobrenos.php">Sobre nós</a>
        <a class="nav-link" href="suporte.php">Suporte</a>
      </nav>
      <div class="header-icons">
        <a class="icon-btn bag-button" href="carrinho.php" aria-label="Sacola de compras"><span
            class="bag-icon"></span><span class="bag-count">0</span></a>
        <a class="icon-btn profile-button" href="login.php" aria-label="Minha conta"><span
            class="profile-icon"></span></a>
      </div>
    </header>

    <section class="withdraw-success">
      <div class="success-big-check">✓</div>
      <h1>SAQUE SOLICITADO<br>COM SUCESSO!</h1>
      <p>Seu pedido de saque foi registrado e será processado.</p>
      <div class="success-withdraw-card">
        <span>VALOR SOLICITADO</span>
        <strong id="successAmount">R$ 0,00</strong>
        <div class="success-data"><span>Conta:</span><b id="successAccount">Conta bancária informada</b></div>
        <div class="success-data"><span>Status:</span><b class="status-processing">Em processamento</b></div>
      </div>
      <p class="success-note">Você poderá acompanhar a atualização do saldo no painel do gerente.</p>
      <div class="success-actions">
        <a class="btn" href="financeiro.php">VOLTAR AO PAINEL</a>
        <a class="btn secondary-btn" href="index.php">IR PARA EVENTOS</a>
      </div>
    </section>

    <footer class="footer">
      <div class="footer-grid">
        <div><img class="footer-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow">
          <p>Sua plataforma de confiança para descobrir os melhores eventos e garantir seus ingressos.</p>
        </div>
        <div>
          <h4>NAVEGAÇÃO</h4>
          <p><a href="index.php">Eventos</a></p>
          <p><a href="sobrenos.php">Sobre nós</a></p>
        </div>
        <div>
          <h4>AJUDA</h4>
          <p><a href="sobrenos.php">Sobre nós</a></p>
        <p><a href="suporte.php">Central de suporte</a></p>
</div>
        <div>
          <h4>SIGA-NOS</h4>
          <p><a class="instagram-link" href="https://www.instagram.com/ticketnowofc/?utm_source=ig_web_button_share_sheet" target="_blank" rel="noopener noreferrer" aria-label="Instagram oficial TicketNow">◎ TicketNow</a></p>
        </div>
      </div>
      <div class="footer-bottom">© 2026 ticketNow. Todos os direitos reservados</div>
    </footer>
  </main>
  <script src="script.js"></script>
</body>

</html>