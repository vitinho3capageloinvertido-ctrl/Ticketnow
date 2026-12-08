<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Relatórios - TicketNow</title><link rel="stylesheet" href="style.css">  <link rel="stylesheet" href="cookies.css">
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
      </nav><div class="header-icons"><a class="icon-btn bag-button" href="carrinho.php"><span class="bag-icon"></span><span class="bag-count">0</span></a><a class="icon-btn profile-button" href="login.php"><span class="profile-icon"></span></a></div></header><div class="manager-layout"><aside class="manager-sidebar"><div class="manager-brand">PAINEL DO<br><span>GERENTE</span></div><a class="manager-link" href="financeiro.php">Visão geral</a><a class="manager-link" href="eventos-admin.php">Criar eventos</a><a class="manager-link" href="clientes.php">Clientes</a><a class="manager-link" href="meusingresso.php">Ingressos</a><a class="manager-link" href="vendas.php">Vendas</a><a class="manager-link active" href="relatorios.php">Relatórios</a><a class="manager-link" href="configuracoes.php">Configurações</a><div class="manager-side-bottom"><a class="manager-link" href="index.php" id="adminLogout">Sair</a></div></aside><section class="manager-main"><div class="manager-top"><div><h1>Relatórios</h1><p>Resumo financeiro das vendas confirmadas, excluindo cancelamentos, pendências e estornos.</p></div></div><div class="finance-filter">
<label>PERÍODO<select id="reportPeriod"><option value="all">Todo o período</option><option value="month">Este mês</option><option value="previous">Mês passado</option><option value="30">Últimos 30 dias</option><option value="7">Últimos 7 dias</option></select></label>
<label>DATA INICIAL<input type="date" id="reportStart"></label>
<label>DATA FINAL<input type="date" id="reportEnd"></label>
<label>CATEGORIA<select id="reportCategory"><option value="all">Todas as categorias</option><option value="Funk">Funk</option><option value="Pagode">Pagode</option><option value="Sertanejo">Sertanejo</option><option value="Rap e Trap">Rap e Trap</option><option value="Pop">Pop</option><option value="Forró">Forró</option><option value="Eletrônica">Eletrônica</option><option value="Samba">Samba</option><option value="Rock">Rock</option><option value="Comédia">Comédia</option><option value="Shows">Shows</option><option value="Outros">Outros</option></select></label>
<button class="btn" type="button" id="applyReportFilter">FILTRAR</button>
</div><p class="catalog-result-count" id="reportCounts"></p><div class="manager-cards"><div class="manager-card"><span class="manager-card-label">FATURAMENTO</span><strong id="reportRevenue">R$ 0,00</strong></div><div class="manager-card"><span class="manager-card-label">LUCRO ESTIMADO</span><strong id="reportProfit">R$ 0,00</strong></div><div class="manager-card"><span class="manager-card-label">TAXAS</span><strong id="reportFees">R$ 0,00</strong></div><div class="manager-card"><span class="manager-card-label">SALDO DISPONÍVEL (GERAL)</span><strong id="reportBalance">R$ 0,00</strong></div></div><section class="manager-panel"><div class="panel-heading"><h2>Como os valores são calculados</h2></div><div class="report-explain"><p><b>Faturamento:</b> soma bruta dos ingressos vendidos.</p><p><b>Taxas:</b> 7% de taxa de serviço cobrados no checkout.</p><p><b>Lucro estimado:</b> 12% do faturamento, como margem operacional do protótipo.</p><p><b>Saldo disponível:</b> vendas líquidas estimadas, descontando 15% de custos operacionais e saques já realizados.</p></div></section></section></div><footer class="footer"><div class="footer-bottom">© 2026 ticketNow. Todos os direitos reservados</div></footer></main><script src="script.js"></script></body></html>