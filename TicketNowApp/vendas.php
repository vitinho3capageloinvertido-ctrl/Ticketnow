<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Vendas - TicketNow</title><link rel="stylesheet" href="style.css">  <link rel="stylesheet" href="cookies.css">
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
      </nav><div class="header-icons"><a class="icon-btn bag-button" href="carrinho.php"><span class="bag-icon"></span><span class="bag-count">0</span></a><a class="icon-btn profile-button" href="login.php"><span class="profile-icon"></span></a></div></header><div class="manager-layout"><aside class="manager-sidebar"><div class="manager-brand">PAINEL DO<br><span>GERENTE</span></div><a class="manager-link" href="financeiro.php">Visão geral</a><a class="manager-link" href="eventos-admin.php">Criar eventos</a><a class="manager-link" href="clientes.php">Clientes</a><a class="manager-link" href="meusingresso.php">Ingressos</a><a class="manager-link active" href="vendas.php">Vendas</a><a class="manager-link" href="relatorios.php">Relatórios</a><a class="manager-link" href="configuracoes.php">Configurações</a><div class="manager-side-bottom"><a class="manager-link" href="index.php" id="adminLogout">Sair</a></div></aside><section class="manager-main"><div class="manager-top"><div><h1>Detalhes das vendas</h1><p>Lista completa das compras realizadas no TicketNow.</p></div></div>
<div class="finance-filter"><label>PERÍODO<select id="salesPeriod"><option value="all">Todo o período</option><option value="month">Este mês</option><option value="previous">Mês passado</option><option value="30">Últimos 30 dias</option><option value="7">Últimos 7 dias</option></select></label>
<label>BUSCAR PEDIDO, CLIENTE OU EVENTO<input id="salesSearch" type="search" placeholder="Digite para buscar"></label>
<label>STATUS<select id="salesStatus"><option value="all">Todos</option><option value="CONFIRMADO">Pagos</option><option value="CANCELADO">Cancelados</option><option value="PENDENTE">Pendentes</option><option value="ESTORNADO">Estornados</option></select></label>
<label>CATEGORIA<select id="salesCategory"><option value="all">Todas as categorias</option><option value="Funk">Funk</option><option value="Pagode">Pagode</option><option value="Sertanejo">Sertanejo</option><option value="Rap e Trap">Rap e Trap</option><option value="Pop">Pop</option><option value="Forró">Forró</option><option value="Eletrônica">Eletrônica</option><option value="Samba">Samba</option><option value="Rock">Rock</option><option value="Comédia">Comédia</option><option value="Shows">Shows</option><option value="Outros">Outros</option></select></label>
<label>DATA INICIAL<input type="date" id="salesStart"></label>
<label>DATA FINAL<input type="date" id="salesEnd"></label>
<button class="btn" type="button" id="clearSalesFilters">LIMPAR</button></div>
<p class="catalog-result-count" id="salesResultCount" aria-live="polite"></p><section class="manager-panel"><div id="salesDetails" class="sales-table deep-sales"></div></section></section></div><footer class="footer"><div class="footer-bottom">© 2026 ticketNow. Todos os direitos reservados</div></footer></main><script src="script.js"></script></body></html>