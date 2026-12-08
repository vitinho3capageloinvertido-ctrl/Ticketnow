<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Sobre nós - TicketNow</title>
  <link rel="stylesheet" href="style.css">
<style>
    .about-ticketnow { max-width: 850px; margin: 34px auto; padding: 34px; }
    .about-ticketnow h2 { margin-bottom: 22px; }
    .about-ticketnow h3 { margin: 25px 0 9px; color: #f4c400; font-size: 17px; }
    .about-ticketnow p { color: #bdbdbd; line-height: 1.8; margin: 0 0 12px; }
    .about-ticketnow .about-lead { color: #f1f1f1; font-size: 18px; line-height: 1.75; }
    [data-theme="light"] .about-ticketnow p { color: #555; }
    [data-theme="light"] .about-ticketnow .about-lead { color: #222; }
    @media(max-width:700px) { .about-ticketnow { margin: 22px 14px; padding: 22px; } .about-ticketnow .about-lead { font-size: 16px; } }
    </style>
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
        <a class="nav-link" href="sobrenos.php" aria-current="page">Sobre nós</a>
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
    <div class="content">
      <div class="form-card about-ticketnow">
        <h2>SOBRE NÓS</h2>
        <p class="about-lead">A TicketNow nasceu em 2026 com um objetivo: tornar a descoberta e a compra de ingressos para eventos mais simples, práticas e acessíveis.</p>
        <h3>Uma nova forma de viver eventos</h3>
        <p>Queremos aproximar pessoas de experiências que merecem ser lembradas. Reunimos eventos de diferentes estilos em um só lugar, para que cada pessoa encontre opções para sair da rotina, descobrir novos artistas e compartilhar bons momentos.</p>
        <h3>Praticidade do começo ao fim</h3>
        <p>Acreditamos que comprar um ingresso deve ser uma experiência clara e intuitiva. Por isso, nosso projeto prioriza uma navegação simples, informações organizadas sobre cada evento e acesso prático aos ingressos digitais.</p>
        <h3>Nosso compromisso</h3>
        <p>Trabalhamos para oferecer uma experiência de compra agradável, com atenção aos detalhes, comunicação objetiva e uma apresentação transparente das informações disponíveis sobre os eventos.</p>
        <h3>Nosso propósito para o futuro</h3>
        <p>Queremos continuar evoluindo a TicketNow, ampliando a variedade de experiências e melhorando a jornada de quem procura um evento e de quem deseja criar momentos especiais. Cada melhoria tem o mesmo foco: facilitar o caminho entre a vontade de sair e a experiência ao vivo.</p>
      </div>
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