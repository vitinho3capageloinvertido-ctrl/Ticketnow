<?php
// TicketNow - arquivo PHP
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Criar e gerenciar eventos - TicketNow</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="cookies.css"><script src="cookies.js" defer></script></head>
<body><main class="page manager-page">
<header class="header"><a href="index.php"><img class="logo" src="https://i.imgur.com/0fHau9X.png" alt="TicketNow"></a><nav class="nav" aria-label="Navegação principal">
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
      </nav><div class="header-icons"><a class="icon-btn bag-button" href="carrinho.php" aria-label="Sacola"><span class="bag-icon"></span><span class="bag-count">0</span></a><a class="icon-btn profile-button" href="login.php" aria-label="Conta"><span class="profile-icon"></span></a></div></header>
<div class="manager-layout"><aside class="manager-sidebar"><div class="manager-brand">PAINEL DO<br><span>GERENTE</span></div><a class="manager-link" href="financeiro.php">Visão geral</a><a class="manager-link active" href="eventos-admin.php">Criar e gerenciar eventos</a><a class="manager-link" href="index.php">Ver site</a><a class="manager-link" href="clientes.php">Clientes</a><a class="manager-link" href="vendas.php">Vendas</a><a class="manager-link" href="relatorios.php">Relatórios</a><a class="manager-link" href="configuracoes.php">Configurações</a><div class="manager-side-bottom"><a class="manager-link" href="index.php" id="adminLogout">Sair</a></div></aside>
<section class="manager-main"><div class="manager-top"><div><h1>Criar evento</h1><p>Cadastre seus próprios eventos nesta página, sem editar HTML, CSS ou JavaScript. O site organiza as informações automaticamente.</p></div><a href="index.php" class="btn">VER EVENTOS</a></div>
<div class="event-workflow-tip" role="note"><strong>Como funciona:</strong> você preenche as informações, escolhe a imagem, confere a prévia e clica em <b>Publicar evento</b>. A capa, os dados e os setores aparecem automaticamente para o público, dentro do padrão visual do TicketNow.</div>
<form id="createEventForm" class="new-event-form manager-panel">
<h2 id="eventFormHeading">Informações do evento</h2>
<div class="event-form-grid">
<div class="field full"><label for="newEventName">NOME DO EVENTO *</label><input id="newEventName" name="nome" maxlength="100" minlength="3" placeholder="Ex.: Festival de Música 2026" required></div>
<div class="field"><label for="newEventDate">DATA DO EVENTO *</label><input id="newEventDate" name="dataEvento" type="date" required></div>
<div class="field"><label for="newEventOpening">ABERTURA DOS PORTÕES *</label><input id="newEventOpening" name="abertura" type="time" required></div>
<div class="field"><label for="newEventEndDate">DATA DE ENCERRAMENTO (OPCIONAL)</label><input id="newEventEndDate" name="dataFim" type="date"></div>
<div class="field"><label for="newEventEndTime">HORÁRIO DE ENCERRAMENTO (OPCIONAL)</label><input id="newEventEndTime" name="horaFim" type="time"></div>
<p class="form-hint full">O evento sai do site automaticamente após seu encerramento. Preencha os dois campos acima para definir o término, inclusive se for no dia seguinte. Se deixar em branco, o sistema usará o horário de abertura somado à duração informada (ou o fim do dia, quando não houver duração em horas). Horário de Brasília.</p>
<div class="field full"><label for="newEventLocal">LOCAL / ENDEREÇO DO EVENTO *</label><input id="newEventLocal" name="local" minlength="5" maxlength="180" placeholder="Ex.: Espaço Cultural, Rua Exemplo, 123 - São Paulo, SP" required></div>
<div class="field full"><label for="newEventMap">LOCAL PARA ABRIR NO GOOGLE MAPS</label><input id="newEventMap" name="mapAddress" maxlength="250" placeholder="Ex.: Rua Exemplo, 123, São Paulo - SP"></div>
<div class="field"><label for="newEventCategory">CATEGORIA *</label><select id="newEventCategory" name="categoria" required><option value="Funk">Funk</option><option value="Pagode">Pagode</option><option value="Sertanejo">Sertanejo</option><option value="Rap e Trap">Rap e Trap</option><option value="Pop">Pop</option><option value="Forró">Forró</option><option value="Eletrônica">Eletrônica</option><option value="Samba">Samba</option><option value="Rock">Rock</option><option value="Comédia">Comédia</option><option value="Shows">Shows</option><option value="Outros">Outros</option></select></div>
<div class="field"><label for="newEventClass">CLASSIFICAÇÃO *</label><select id="newEventClass" name="classificacao" required><option value="L">Livre</option><option value="+10">+10</option><option value="+12">+12</option><option value="+14">+14</option><option value="+16">+16</option><option value="+18">+18</option></select></div>
<div class="field"><label for="newEventDuration">DURAÇÃO *</label><input id="newEventDuration" name="duracao" maxlength="45" placeholder="Ex.: 4 horas" required></div>
<div class="field full"><label for="newEventDesc">DESCRIÇÃO *</label><textarea id="newEventDesc" name="descricao" rows="5" minlength="20" maxlength="2400" placeholder="Conte como será o evento, as atrações e o que o público pode esperar..." required></textarea></div>
</div><h2>Imagem do evento</h2><p class="form-hint">Você envia uma única imagem (JPG, PNG ou WEBP, até 4 MB) ou coloca um link HTTPS. O site adapta automaticamente a capa aos formatos da home, detalhes e sacola, sem distorcer a foto. Para melhor resultado, prefira imagens horizontais.</p>
<div class="event-image-section"><div><div class="field"><label for="newEventImage">ENVIAR IMAGEM DO COMPUTADOR</label><input id="newEventImage" type="file" accept="image/jpeg,image/png,image/webp"></div><div class="field"><label for="newEventImageUrl">OU COLAR URL DA IMAGEM</label><input id="newEventImageUrl" type="url" placeholder="https://exemplo.com/imagem.jpg"></div></div><div class="event-preview"><img id="eventUploadPreview" alt="Prévia da imagem do evento" hidden><span>Pré-visualização da capa</span></div></div>
<h2>Valores dos ingressos</h2><div class="event-form-grid three"><div class="field"><label for="newEventPrice">PISTA (R$) *</label><input id="newEventPrice" type="number" min="0.01" max="10000" step="0.01" placeholder="89,90" required></div><div class="field"><label for="newEventVip">VIP INTENSE (R$) *</label><input id="newEventVip" type="number" min="0.01" max="10000" step="0.01" placeholder="149,90" required></div><div class="field"><label for="newEventCamarote">CAMAROTE (R$) *</label><input id="newEventCamarote" type="number" min="0.01" max="10000" step="0.01" placeholder="189,90" required></div></div>
<section class="event-live-preview" aria-label="Prévia do evento antes da publicação">
  <h2>Pré-visualização automática</h2>
  <p class="form-hint">Veja como seu evento aparecerá no site. A imagem é enquadrada automaticamente no tamanho de cada página. Esta prévia não publica nada.</p>
  <div class="event-live-preview-grid">
    <div class="event-preview-unit">
      <span class="event-preview-caption">CARD DA PÁGINA INICIAL</span>
      <article class="event-card event-card-preview">
        <div class="event-img event-preview-cover"><img id="newEventCardImage" class="image-slot" alt="Prévia da imagem do card" hidden><span class="event-preview-placeholder">Sua imagem aparece aqui</span></div>
        <h3 id="newEventCardName">NOME DO EVENTO</h3>
        <p id="newEventCardDetails">DATA - LOCAL DO EVENTO</p>
        <span class="btn event-preview-fake-btn" aria-hidden="true">VER</span>
      </article>
    </div>
    <div class="event-preview-unit">
      <span class="event-preview-caption">CAPA DA PÁGINA DE DETALHES</span>
      <div class="event-preview-detail">
        <div class="detail-image event-preview-cover"><img id="newEventDetailImage" class="image-slot" alt="Prévia da capa da página de detalhes" hidden><span class="event-preview-placeholder">A mesma imagem, no tamanho dos detalhes</span></div>
        <strong id="newEventDetailName">NOME DO EVENTO</strong>
        <span id="newEventDetailPlace">DATA - LOCAL DO EVENTO</span>
      </div>
    </div>
  </div>
</section>
<div id="eventCreateStatus" class="event-create-status" role="status" aria-live="polite"></div><div class="event-editor-buttons"><button id="saveNewEvent" type="submit" class="btn event-publish-button">PUBLICAR EVENTO</button><button id="cancelEventEdit" type="button" class="btn event-cancel-button" hidden>CANCELAR EDIÇÃO</button></div>
</form><section class="manager-panel new-event-list" aria-label="Gerenciar eventos"><div class="event-admin-heading"><div><h2>Gerenciar eventos</h2><p class="form-hint">Edite, ative, inative ou exclua eventos. Depois do horário de término, eventos ficam inativos automaticamente. Você pode reativar manualmente mesmo com a data passada; o evento voltará ao site e continuará ativo até você inativá-lo.</p></div><strong id="managedEventsCount" class="event-admin-count"></strong></div><div id="eventManageStatus" class="event-create-status" role="status" aria-live="polite"></div><div class="finance-filter admin-event-filter">
  <label>BUSCA<input type="search" id="eventAdminSearch" placeholder="Artista ou local"></label>
  <label>CATEGORIA<select id="eventAdminCategory"><option value="all">Todas</option><option value="Funk">Funk</option><option value="Pagode">Pagode</option><option value="Sertanejo">Sertanejo</option><option value="Rap e Trap">Rap e Trap</option><option value="Pop">Pop</option><option value="Forró">Forró</option><option value="Eletrônica">Eletrônica</option><option value="Samba">Samba</option><option value="Rock">Rock</option><option value="Comédia">Comédia</option><option value="Shows">Shows</option><option value="Outros">Outros</option></select></label>
  <label>STATUS<select id="eventAdminStatus"><option value="all">Todos</option><option value="active">Ativos</option><option value="inactive">Inativos/encerrados</option></select></label>
  <label>DATA INICIAL<input type="date" id="eventAdminStart"></label>
  <label>DATA FINAL<input type="date" id="eventAdminEnd"></label>
  <button type="button" class="btn" id="clearEventAdminFilters">LIMPAR</button>
</div>
<div id="publishedEvents"><p class="muted-copy">Carregando eventos...</p></div></section></section></div>
<footer class="footer"><div class="footer-bottom">© 2026 TicketNow. Todos os direitos reservados.</div></footer></main><script src="script.js"></script></body></html>
