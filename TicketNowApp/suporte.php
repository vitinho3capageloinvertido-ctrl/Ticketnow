<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Central de Suporte - TicketNow</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head>
<body>
  <main class="page">
    <header class="header">
      <img class="logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow" onclick="location.href='index.php'" style="cursor:pointer">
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
        <a class="nav-link" href="suporte.php" aria-current="page">Suporte</a>
      </nav>
      <div class="header-icons">
        <a class="icon-btn bag-button" href="carrinho.php" aria-label="Sacola de compras"><span class="bag-icon" aria-hidden="true"></span><span class="bag-count">0</span></a>
        <a class="icon-btn profile-button" href="login.php" aria-label="Minha conta"><span class="profile-icon" aria-hidden="true"></span></a>
      </div>
    </header>
    <section class="support-page">
      <div class="support-heading">
        <span class="support-eyebrow">ESTAMOS AQUI PARA AJUDAR</span>
        <h1>Central de <span>Suporte</span></h1>
        <p>Teve algum problema com o TicketNow? Conte o que aconteceu e nossa equipe poderá analisar a solicitação.</p>
      </div>
      <div class="support-panel">
        <form id="supportForm" class="support-form">
          <h2>Fale com a TicketNow</h2>
          <p class="support-subtitle">Preencha os dados abaixo para enviar sua solicitação.</p>
          <div class="support-grid">
            <div class="support-field">
              <label for="supportName">Nome completo <span>*</span></label>
              <input type="text" id="supportName" name="name" autocomplete="name" minlength="2" maxlength="120" placeholder="Digite seu nome completo" required>
            </div>
            <div class="support-field">
              <label for="supportEmail">E-mail <span>*</span></label>
              <input type="email" id="supportEmail" name="email" autocomplete="email" maxlength="254" placeholder="seuemail@exemplo.com" required>
            </div>
            <div class="support-field support-full">
              <label for="supportIssue">Qual é o problema? <span>*</span></label>
              <select id="supportIssue" name="issue" required>
                <option value="" selected disabled>Selecione o motivo do contato</option>
                <option value="compra">Dificuldade para comprar ingressos</option>
                <option value="pagamento">Problemas com o pagamento</option>
                <option value="ingressos">Não consigo acessar meus ingressos</option>
                <option value="conta">Login, cadastro ou senha</option>
                <option value="evento">Dúvida sobre um evento</option>
                <option value="reembolso">Cancelamento ou reembolso</option>
                <option value="outro">Outro assunto</option>
              </select>
            </div>
            <div class="support-field support-full">
              <label for="supportDescription">Descreva seu problema detalhadamente <span>*</span></label>
              <textarea id="supportDescription" name="description" required minlength="20" maxlength="3000" rows="7" placeholder="Explique o que aconteceu, quando ocorreu e o que você já tentou fazer..."></textarea>
              <small>Escreva pelo menos 20 caracteres. Não informe senhas ou dados de cartão.</small>
            </div>
          </div>
          <div id="supportStatus" class="support-status" role="status" aria-live="polite"></div>
          <button class="btn support-submit" type="submit" id="supportSend">ENVIAR SOLICITAÇÃO</button>
        </form>
        <aside class="support-info">
          <h3>Como podemos ajudar?</h3>
          <p>Selecione o assunto e explique sua situação para facilitar a análise.</p>
          <div class="support-info-row"><span class="support-info-number">01</span><div><strong>Selecione o assunto</strong><span>Indique o tipo de problema encontrado.</span></div></div>
          <div class="support-info-row"><span class="support-info-number">02</span><div><strong>Conte o que houve</strong><span>Informe os detalhes para identificar a situação.</span></div></div>
          <div class="support-info-row"><span class="support-info-number">03</span><div><strong>Envie a solicitação</strong><span>Guarde o número de protocolo exibido após o envio.</span></div></div>
          <p class="support-notice">Para sua segurança, nunca compartilhe senha, código de autenticação ou dados completos de cartão de crédito.</p>
        </aside>
      </div>
    </section>
    <footer class="footer">
      <div class="footer-grid">
        <div><img class="footer-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow" onclick="location.href='index.php'" style="cursor:pointer"><p>Sua plataforma de confiança para descobrir os melhores eventos e garantir seus ingressos.</p></div>
        <div><h4>NAVEGAÇÃO</h4><p><a href="index.php">Eventos</a></p><p><a href="sobrenos.php">Sobre nós</a></p></div>
        <div><h4>AJUDA</h4><p><a href="suporte.php">Central de suporte</a></p></div>
        <div><h4>SIGA-NOS</h4><p><a class="instagram-link" href="https://www.instagram.com/ticketnowofc/?utm_source=ig_web_button_share_sheet" target="_blank" rel="noopener noreferrer" aria-label="Instagram oficial TicketNow">◎ TicketNow</a></p></div>
      </div>
      <div class="footer-bottom">© 2026 TicketNow. Todos os direitos reservados</div>
    </footer>
  </main>
  <script src="script.js"></script>
</body>
</html>
