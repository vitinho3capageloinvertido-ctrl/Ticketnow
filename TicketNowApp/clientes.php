<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Clientes - TicketNow</title><link rel="stylesheet" href="style.css">  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head><body><main class="page manager-page"><header class="header"><img class="logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow" onclick="location.href='index.php'"><nav class="nav" aria-label="Navegação principal">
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
      </nav><div class="header-icons"><a class="icon-btn bag-button" href="carrinho.php"><span class="bag-icon"></span><span class="bag-count">0</span></a><a class="icon-btn profile-button" href="login.php"><span class="profile-icon"></span></a></div></header><div class="manager-layout"><aside class="manager-sidebar"><div class="manager-brand">PAINEL DO<br><span>GERENTE</span></div><a class="manager-link" href="financeiro.php">Visão geral</a><a class="manager-link" href="eventos-admin.php">Criar eventos</a><a class="manager-link active" href="clientes.php">Clientes</a><a class="manager-link" href="meusingresso.php">Ingressos</a><a class="manager-link" href="vendas.php">Vendas</a><a class="manager-link" href="relatorios.php">Relatórios</a><a class="manager-link" href="configuracoes.php">Configurações</a><div class="manager-side-bottom"><a class="manager-link" href="index.php" id="adminLogout">Sair</a></div></aside><section class="manager-main"><div class="manager-top"><div><h1>Clientes</h1><p>Clientes cadastrados e compradores do site.</p></div></div>
<div class="finance-filter"><label>BUSCAR<input id="clientSearch" type="search" placeholder="Nome, CPF ou e-mail"></label>
<label>TIPO DE CLIENTE<select id="clientType"><option value="all">Todos os clientes</option><option value="buyers">Com compras pagas</option><option value="noorders">Sem compras pagas</option></select></label></div><p class="catalog-result-count" id="clientsResultCount" aria-live="polite"></p><section class="manager-panel"><div id="clientList" class="client-list"></div></section></section></div><footer class="footer"><div class="footer-bottom">© 2026 ticketNow. Todos os direitos reservados</div></footer></main><script src="script.js"></script></body></html>