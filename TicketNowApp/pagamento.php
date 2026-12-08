<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Pagamento - TicketNow</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head>

<body>
  <main class="page">
    <header class="header">
      <!-- IMAGEM: logo TicketNow do cabecalho -->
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
        <a class="icon-btn bag-button" href="carrinho.php" aria-label="Sacola de compras">
          <span class="bag-icon" aria-hidden="true"></span><span class="bag-count">0</span>
        </a>
        <a class="icon-btn profile-button" href="login.php" aria-label="Minha conta">
          <span class="profile-icon" aria-hidden="true"></span>
        </a>
      </div>
    </header>
    <div class="content"><a class="back" href="carrinho.php">←</a>
      <section class="payment-layout">
        <div class="payment-methods-panel">
          <h3 class="payment-section-title">ESCOLHA O MEIO DE PAGAMENTO</h3>

          <label class="payment-choice" role="radio">
            <input type="radio" name="paymentMethod" value="pix">
            <span class="payment-radio" aria-hidden="true"></span>
            <span class="payment-choice-content">
              <strong>PIX</strong>
              <span class="payment-choice-logo">
                <!-- IMAGEM: icone PIX de alta qualidade -->
                <img class="payment-logo-image" src="pix-logo-transparent.png" alt="Pix">
              </span>
            </span>
          </label>

          <label class="payment-choice" role="radio">
            <input type="radio" name="paymentMethod" value="card">
            <span class="payment-radio" aria-hidden="true"></span>
            <span class="payment-choice-content">
              <strong>Cartão de crédito</strong>
              <span class="payment-choice-logo card-logo-wrap" aria-label="Bandeiras aceitas">
                <span class="card-brand visa-brand">VISA</span>
                <span class="card-brand mastercard-brand"><i></i><i></i></span>
                <span class="card-brand elo-brand">elo</span>
                <span class="card-brand amex-brand">AMEX</span>
              </span>
            </span>
          </label>

          <button class="btn payment-continue" id="continuePayment" type="button">CONTINUAR</button>
          <div id="paymentMethodAlert" class="payment-method-alert"></div>
        </div>

        <div class="payment-summary-panel">
          <h3 class="payment-section-title">RESUMO DO PEDIDO</h3>
          <div id="paymentItems" class="payment-items"></div>
          <div class="payment-total-row">
            <span>TOTAL</span>
            <strong id="paymentTotal"></strong>
          </div>

          <div class="client-data-block"><p class="payment-help-copy">Os dados abaixo são necessários para identificar o comprador.</p>
            <h3 class="payment-section-title">DADOS DO CLIENTE</h3>
            <form id="clientForm">
              <div class="field"><label>Nome completo *</label><input required minlength="3" maxlength="120" autocomplete="name" placeholder="Ex.: Maria Silva"></div>
              <div class="field"><label>CPF *</label><input id="clientCpf" required inputmode="numeric" pattern="[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}" maxlength="14" placeholder="000.000.000-00"></div>
              <div class="field"><label>E-mail *</label><input type="email" required autocomplete="email" placeholder="seuemail@exemplo.com"></div>
              <div class="field"><label>Telefone *</label><input required data-mask="phone" inputmode="tel" pattern="\([0-9]{2}\) [0-9]{4,5}-[0-9]{4}" maxlength="15" autocomplete="tel" placeholder="(11) 99999-9999"></div>
            </form>
            <div id="paymentAlert" class="alert"></div>
          </div>
        </div>
      </section>
    </div>
    <footer class="footer">
      <div class="footer-grid">
        <div>
          <!-- IMAGEM: logo TicketNow do rodape -->
          <img class="footer-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow"
            onclick="window.location.href='index.php'" style="cursor:pointer">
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