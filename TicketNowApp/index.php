<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>TicketNow - Home</title>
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
        <a class="nav-link" href="index.php" aria-current="page">Eventos</a>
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

    <section class="hero">
      <!-- IMAGEM: imagem grande de fundo atras da escrita SEU PROXIMO EVENTO -->
      <img class="hero-image" src="https://i.imgur.com/Ivii7Jc.jpeg" alt="Imagem principal do evento">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1>SEU PRÓXIMO<br>EVENTO. <span class="yellow">AGORA.</span></h1>
        <p>Encontre os melhores eventos<br>e garanta o seu ingresso.</p>
      </div>
    </section>
    <div class="feature-bar">
      <div class="feature"><!-- IMAGEM: icone de variedade --><img class="feature-image"
          src="https://i.imgur.com/BxpO0AU.png" alt="Variedade">
        <div><b>VARIEDADE</b><br><span>Shows, festas, teatro, eventos e muito mais.</span></div>
      </div>
      <div class="feature"><!-- IMAGEM: icone dos melhores precos --><img class="feature-image"
          src="https://i.imgur.com/lHkjijk.png" alt="Melhores precos">
        <div><b>OS MELHORES PREÇOS</b><br><span>Compre o ingresso com as melhores ofertas.</span></div>
      </div>
      <div class="feature"><!-- IMAGEM: icone de ingresso digital --><img class="feature-image"
          src="https://i.imgur.com/68NSd1E.png" alt="Ingresso digital">
        <div><b>INGRESSO DIGITAL</b><br><span>Mais praticidade e ingresso 100% digital.</span></div>
      </div>
    </div>
    <h2 class="section-title">DESCUBRA SEU PRÓXIMO EVENTO</h2>
    <div class="home-catalog-toolbar">
      
      <div class="finance-filter home-filter-controls">
        <label>BUSCAR EVENTO OU CIDADE<input id="homeSearch" type="search" placeholder="Artista, nome ou cidade"></label>
        <label>CATEGORIA<select id="homeCategory"><option value="all">Todas as categorias</option></select></label>
        <label>DATA INICIAL<input type="date" id="homeStart"></label>
        <label>DATA FINAL<input type="date" id="homeEnd"></label>
        <button class="btn" id="homeClearFilters" type="button">LIMPAR FILTROS</button>
      </div>
      <p class="catalog-result-count" id="homeResultCount" aria-live="polite">Carregando eventos...</p>
    </div>
    <section class="events" id="categorias">
      <article class="event-card" hidden data-default-event="1">
        <div class="event-img"><!-- IMAGEM: capa do evento SHOW NACIONAL --><img class="image-slot"
            src="https://i.imgur.com/oIWvEEu.jpeg" alt="SHOW NACIONAL"></div>
        <h3>SHOW NACIONAL</h3>
        <p>20 SET - JD EUROPA - SP</p><a class="btn" href="detalhesevento1.php">VER</a>
      </article>
      <article class="event-card" hidden data-default-event="2">
        <div class="event-img"><!-- IMAGEM: capa do evento STAND UP COMEDY --><img class="image-slot"
            src="https://i.imgur.com/hUmnZBS.jpeg" alt="STAND UP COMEDY"></div>
        <h3>STAND UP COMEDY</h3>
        <p>22 SET - PINHEIROS - SP</p><a class="btn" href="detalhesevento2.php">VER</a>
      </article>
      <article class="event-card" hidden data-default-event="3">
        <div class="event-img"><!-- IMAGEM: capa do evento MC IG --><img class="image-slot"
            src="https://i.imgur.com/ZcefrRq.jpeg" alt="MC IG"></div>
        <h3>MC IG</h3>
        <p>20 OUT - BLUMENAU - SC</p><a class="btn" href="detalhesevento3.php">VER</a>
      </article>
      <article class="event-card" hidden data-default-event="4">
        <div class="event-img"><!-- IMAGEM: capa do evento TURMA DO PAGODE --><img class="image-slot"
            src="https://i.imgur.com/U6wHhDt.jpeg" alt="TURMA DO PAGODE"></div>
        <h3>TURMA DO PAGODE</h3>
        <p>29 OUT - BARRA DA TIJUCA - RJ</p><a class="btn" href="detalhesevento4.php">VER</a>
      </article>
    </section>
    <div class="home-loadmore-wrap" id="homeLoadMoreWrap" hidden>
      <button class="btn home-loadmore-button" id="homeLoadMore" type="button">Carregar mais eventos <span aria-hidden="true">↓</span></button>
    </div>
    <section class="banner">
      <!-- IMAGEM: banner "leve os seus eventos no bolso" -->
      <img class="banner-image" src="https://i.imgur.com/64eHGuC.png" alt="Banner TicketNow">
      <div>
        <h2>LEVE OS SEUS<br>EVENTOS NO <span class="yellow">BOLSO.</span></h2>
        <p>Acesse o TicketNow e tenha os melhores eventos na palma da sua mão</p>
      </div>
    </section>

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