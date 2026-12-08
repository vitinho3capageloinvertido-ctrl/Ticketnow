<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Detalhes do evento - TicketNow</title>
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
    <div class="content"><a class="back" href="index.php">←</a>
      <section class="event-detail">
        <div>
          <div class="detail-image"><!-- IMAGEM: imagem principal do evento selecionado --><img id="eventImage"
              class="image-slot" src="COLE_AQUI_O_LINK_DO_EVENTO_1" alt=""></div>
          <div class="info-list"> Classificação: <b id="eventClass"></b><br> Duração: <b
              id="eventDuration"></b><br> Abertura dos portões: <b id="eventOpening"></b></div>
        </div>
        <div class="detail-info">
          <h1 id="eventName"></h1>
          <div class="date"><b id="eventDate"></b> - <span id="eventLocal"></span></div>
          <p id="eventDescription">O melhor evento com atrações incríveis em um só lugar.</p>
          <div class="price-box">INGRESSOS A PARTIR DE<strong id="eventPrice"></strong><a class="btn"
              style="display:inline-block;margin-top:15px" id="goSector" href="setores.php?evento=1">VER INGRESSOS</a></div>
        </div>
      </section>
      <section class="event-extra">
        <div class="event-extra-box"><h3>POR QUE VIVER ESTA EXPERIENCIA?</h3><p>Uma experiencia completa, com informacoes claras, compra pratica e detalhes do evento em um so lugar.</p></div>
        <div class="event-extra-box"><h3>DESTAQUES DO EVENTO</h3><ul id="eventHighlights"></ul></div>
      </section>
      <div class="map-box">
        <h3>COMO CHEGAR AO EVENTO</h3>
        <a class="btn google-map-button" href="https://www.google.com/maps" target="_blank" rel="noopener noreferrer">ABRIR NO GOOGLE MAPS</a>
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
  <script>window.TICKET_EVENTS = { "1": { "nome": "SHOW NACIONAL", "data": "20 SET", "local": "JD EUROPA - SP", "preco": 89.9, "classificacao": "+16", "duracao": "8 horas", "abertura": "20:00", "img": "COLE_AQUI_O_LINK_DO_EVENTO_1" }, "2": { "nome": "STAND UP COMEDY", "data": "22 SET", "local": "PINHEIROS - SP", "preco": 89.9, "classificacao": "+10", "duracao": "3 horas", "abertura": "18:00", "img": "COLE_AQUI_O_LINK_DO_EVENTO_2" }, "3": { "nome": "MC IG", "data": "20 OUT", "local": "BLUMENAU - SC", "preco": 129.9, "classificacao": "+18", "duracao": "5 horas", "abertura": "19:00", "img": "COLE_AQUI_O_LINK_DO_EVENTO_3" }, "4": { "nome": "TURMA DO PAGODE", "data": "29 OUT", "local": "BARRA DA TIJUCA - RJ", "preco": 79.9, "classificacao": "+14", "duracao": "4 horas", "abertura": "18:00", "img": "COLE_AQUI_O_LINK_DO_EVENTO_4" } };</script>
  <script src="script.js"></script>
</body>

</html>