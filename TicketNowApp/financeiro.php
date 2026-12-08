<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Painel Financeiro - TicketNow</title><link rel="stylesheet" href="style.css">  <link rel="stylesheet" href="cookies.css">
  <script src="cookies.js" defer></script>
</head><body><main class="page manager-page">
<header class="header"><img class="logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow" onclick="location.href='index.php'" style="cursor:pointer"><nav class="nav" aria-label="Navegação principal">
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
      </nav><div class="header-icons"><a class="icon-btn bag-button" href="carrinho.php"><span class="bag-icon"></span><span class="bag-count">0</span></a><a class="icon-btn profile-button" href="login.php"><span class="profile-icon"></span></a></div></header>
<div class="manager-layout"><aside class="manager-sidebar"><div class="manager-brand">PAINEL DO<br><span>GERENTE</span></div><a class="manager-link" href="financeiro.php">Visão geral</a><a class="manager-link" href="eventos-admin.php">Criar eventos</a><a class="manager-link" href="clientes.php">Clientes</a><a class="manager-link" href="meusingresso.php">Ingressos</a><a class="manager-link active" href="financeiro.php">Financeiro</a><a class="manager-link" href="relatorios.php">Relatórios</a><a class="manager-link" href="configuracoes.php">Configurações</a><div class="manager-side-bottom"><a class="manager-link" href="index.php" id="adminLogout">Sair</a></div></aside>
<section class="manager-main"><div class="manager-top"><div><h1>Painel financeiro</h1><p>Dados atualizados automaticamente com base nas vendas registradas no site.</p></div><a class="btn manager-withdraw-top" href="saque.php">RETIRAR SALDO</a></div>

<div class="finance-filter"><label>PERÍODO<select id="financePeriod"><option value="all">Todo o período</option><option value="month">Este mês</option><option value="previous">Mês passado</option><option value="30">Últimos 30 dias</option><option value="7">Últimos 7 dias</option></select></label><label>DATA INICIAL<input type="date" id="financeStart"></label><label>DATA FINAL<input type="date" id="financeEnd"></label><label>CATEGORIA<select id="financeCategory"><option value="all">Todas as categorias</option><option value="Funk">Funk</option><option value="Pagode">Pagode</option><option value="Sertanejo">Sertanejo</option><option value="Rap e Trap">Rap e Trap</option><option value="Pop">Pop</option><option value="Forró">Forró</option><option value="Eletrônica">Eletrônica</option><option value="Samba">Samba</option><option value="Rock">Rock</option><option value="Comédia">Comédia</option><option value="Shows">Shows</option><option value="Outros">Outros</option></select></label><button class="btn" id="applyFinanceFilter" type="button">FILTRAR</button></div>
<div class="manager-cards finance-cards"><div class="manager-card"><span class="manager-card-label">INGRESSOS VENDIDOS</span><strong id="financeTickets">0</strong><small id="financeTicketsCompare">Vendas no período selecionado</small></div><div class="manager-card"><span class="manager-card-label">FATURAMENTO</span><strong id="financeRevenue">R$ 0,00</strong><small>Valor bruto das vendas de ingressos</small></div><div class="manager-card"><span class="manager-card-label">LUCRO ESTIMADO</span><strong id="financeProfit">R$ 0,00</strong><small>Estimativa após custos operacionais</small></div><div class="manager-card"><span class="manager-card-label">SALDO DISPONÍVEL</span><strong id="saldoGerente">R$ 0,00</strong><small>Saldo geral atualizado pelas vendas e saques</small></div></div>
<div class="finance-kpis"><div><span>TAXAS RECEBIDAS</span><strong id="financeFees">R$ 0,00</strong></div><div><span>VALOR A REPASSAR</span><strong id="financePayable">R$ 0,00</strong></div><div><span>CLIENTES NO PERÍODO</span><strong id="financeClients">0</strong></div></div>
<div class="finance-order-kpis">
  <div><span>VENDAS PAGAS</span><strong id="financePaid">0</strong></div>
  <div><span>COMPRAS CANCELADAS</span><strong id="financeCancelled">0</strong><small>Quantidade de pedidos</small></div><div><span>VALOR CANCELADO</span><strong id="financeCancelledAmount">R$ 0,00</strong><small>Valor retirado do faturamento</small></div>
  <div><span>PENDENTES</span><strong id="financePending">0</strong></div>
  <div><span>ESTORNADAS</span><strong id="financeRefunded">0</strong></div>
</div>
<div class="manager-grid finance-grid"><section class="manager-panel manager-chart-panel"><div class="panel-heading"><div><h2>Vendas por período</h2><span id="financePeriodLabel">Todo o período</span></div></div><div id="financeChart" class="finance-bars"></div></section>
<section class="manager-panel manager-event-panel"><div class="panel-heading"><div><h2>Vendas por evento</h2><span>Faturamento bruto por evento</span></div></div><div id="financeEvents"></div></section>
<section class="manager-panel manager-recent-panel"><div class="panel-heading"><div><h2>Vendas recentes</h2><span>Detalhes completos das compras</span></div><a href="vendas.php">Ver todas →</a></div><div id="financeRecent" class="sales-table"></div></section>
<aside class="manager-side-column"><div class="manager-balance"><span>Saldo disponível</span><strong id="saldoLateral">R$ 0,00</strong><p>Calculado automaticamente pelas vendas pagas.</p><a class="btn" href="saque.php">SOLICITAR SAQUE</a></div><div class="manager-panel activity-panel"><div class="panel-heading"><div><h2>Acessos rápidos</h2></div></div><div class="activity"><i></i><p><b>Clientes</b><br><a href="clientes.php">Ver clientes cadastrados</a></p></div><div class="activity"><i></i><p><b>Vendas</b><br><a href="vendas.php">Abrir detalhes das vendas</a></p></div><div class="activity"><i></i><p><b>Relatórios</b><br><a href="relatorios.php">Analisar resultados</a></p></div></div></aside></div></section></div>
<footer class="footer"><div class="footer-grid"><div><img class="footer-logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow" onclick="location.href='index.php'"><p>Sua plataforma de confiança para descobrir os melhores eventos e garantir seus ingressos.</p></div><div><h4>NAVEGAÇÃO</h4><p><a href="index.php">Eventos</a></p><p><a href="sobrenos.php">Sobre nós</a></p></div><div><h4>GERENTE</h4><p><a href="clientes.php">Clientes</a></p><p><a href="vendas.php">Vendas</a></p></div><div><h4>RELATÓRIOS</h4><p><a href="relatorios.php">Financeiro</a></p></div></div><div class="footer-bottom">© 2026 ticketNow. Todos os direitos reservados</div></footer></main><script src="script.js"></script></body></html>