<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Retirar saldo - TicketNow</title>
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

    <div class="content">
      <a class="back" href="financeiro.php">←</a>
      <section class="withdraw-page">
        <div class="withdraw-header">
          <span class="withdraw-icon">R$</span>
          <div>
            <h1>RETIRAR SALDO</h1>
            <p>Transfira o saldo disponível para sua conta bancária.</p>
          </div>
        </div>

        <div class="withdraw-balance">
          <span>SALDO DISPONÍVEL</span>
          <strong id="withdrawBalance">R$ 14.290,00</strong>
        </div>

        <form class="withdraw-form" id="withdrawForm">
          <div class="field full-field">
            <label>Valor que deseja sacar</label>
            <input id="withdrawAmount" inputmode="decimal" required placeholder="Ex.: 500,00">
            <small id="withdrawError" class="withdraw-error"></small>
          </div>

          <div class="withdraw-divider">DADOS DA CONTA BANCÁRIA</div>

          <div class="form-grid">
            <div class="field"><label>Nome do titular</label><input id="holderName" required
                placeholder="Ex.: Maria Silva"></div>
            <div class="field"><label>CPF</label><input id="holderDocument" required inputmode="numeric" pattern="[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}" maxlength="14" placeholder="000.000.000-00">
            </div>
            <div class="field"><label>Banco</label><input id="bankName" required placeholder="Ex.: Banco do Brasil"></div>
            <div class="field"><label>Agência</label><input id="bankAgency" required inputmode="numeric" placeholder="Ex.: 1234"></div>
            <div class="field"><label>Conta</label><input id="bankAccount" required inputmode="numeric" placeholder="Ex.: 12345678"></div>
            <div class="field"><label>Tipo de conta</label><select id="accountType" required>
                <option value="">Selecione</option>
                <option>Conta corrente</option>
                <option>Conta poupança</option>
              </select></div>
            <div class="field full"><label>Chave Pix</label><input id="pixKey" required
                placeholder="Ex.: seuemail@exemplo.com"></div>
          </div>

          <div class="withdraw-security">Confira os dados antes de confirmar. O saque será encaminhado para a conta
            informada.</div>
          <button class="btn withdraw-submit" type="submit">CONFIRMAR SAQUE</button>
        </form>
      </section>
    </div>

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