
/* TicketNow API base (funciona em subpasta do XAMPP) */
(function(){
  if (typeof window === 'undefined') return;
  var path = window.location.pathname || '/';
  // remove arquivo atual, fica a pasta do site
  if (path.endsWith('.php') || path.endsWith('.html')) {
    path = path.replace(/\/[^\/]*$/, '');
  }
  path = path.replace(/\/$/, '');
  window.TN_API_BASE = path + '/api';
  var _fetch = window.fetch;
  window.fetch = function(input, init) {
    if (typeof input === 'string' && input.indexOf('/api/') === 0) {
      input = window.TN_API_BASE + input.slice(4);
    }
    return _fetch.call(this, input, init);
  };
})();

/* Página simples do ingresso digital. */
(() => {
  const esc = value => String(value ?? '—').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  document.addEventListener('DOMContentLoaded', async () => {
    const area = document.getElementById('ticketView');
    if (!area) return;
    if (!isLoggedIn()) {
      area.innerHTML = '<div class="no-tickets"><h1>ENTRE NA SUA CONTA</h1><p>Entre para consultar seu ingresso digital.</p><a class="btn" href="login.php">ENTRAR</a></div>';
      return;
    }
    area.innerHTML = '<div class="no-tickets"><p>Carregando ingresso...</p></div>';
    let tickets;
    try { tickets = await getOwnedTickets(); }
    catch (error) {
      area.innerHTML = `<div class="no-tickets"><h1>NÃO FOI POSSÍVEL CARREGAR</h1><p>${esc(error.message)}</p><a class="btn" href="meusingresso.php">VOLTAR</a></div>`;
      return;
    }
    const params = new URLSearchParams(location.search);
    const requestedId = params.get('ticket');
    const requestedOrder = params.get('pedido');
    const indexParam = params.get('index');
    let ticket = requestedId ? tickets.find(item => item.ticketId === requestedId) : null;
    if (!ticket && requestedOrder) ticket = tickets.find(item => String(item.pedido) === requestedOrder);
    if (!ticket && indexParam !== null && /^\d+$/.test(indexParam)) ticket = tickets[Number(indexParam)];
    if (!ticket) {
      area.innerHTML = '<div class="no-tickets"><h1>INGRESSO NÃO ENCONTRADO</h1><p>Confira os ingressos associados à sua conta.</p><a class="btn" href="meusingresso.php">MEUS INGRESSOS</a></div>';
      return;
    }
    const ev = ticket.eventoResumo || EVENTS[ticket.evento] || {};
    const buyer = ticket.cliente || {};
    const used = !!ticket.usedAt;
    const qrUrl = '/api/tickets/qr.svg?ticket=' + encodeURIComponent(ticket.ticketId) + '&chave=' + encodeURIComponent(ticket.qrKey || '');
    const validationUrl = 'validar-ingresso.php?ticket=' + encodeURIComponent(ticket.ticketId) + '&chave=' + encodeURIComponent(ticket.qrKey || '');
    const bought = new Date(ticket.compradoEm || Date.now());
    const total = Number(ticket.totalCompra ?? ticket.preco ?? 0);
    area.innerHTML = `<article class="ticket-view">
      <div class="ticket-view-head"><span class="label">INGRESSO DIGITAL · ${used ? 'UTILIZADO' : esc(ticket.status || 'CONFIRMADO')}</span><h1>${esc(ev.nome || ticket.eventoNome || 'Evento')}</h1><p>Apresente este ingresso e o QR Code na entrada do evento.</p></div>
      <div class="ticket-view-body">
        ${ev.img ? `<div class="ticket-event-image"><img src="${esc(ev.img)}" alt="${esc(ev.nome || 'Evento')}"></div>` : ''}
        <div class="ticket-data-grid">
          <div><span>DATA DO EVENTO</span><strong>${esc(ev.data || 'Consulte os detalhes')}</strong></div>
          <div><span>LOCAL</span><strong>${esc(ev.local || 'Consulte os detalhes')}</strong></div>
          <div><span>SETOR</span><strong>${esc(ticket.setor)}</strong></div>
          <div><span>INGRESSO</span><strong>1 unidade</strong></div>
          <div><span>CLASSIFICAÇÃO</span><strong>${esc(ev.classificacao || 'Consulte o evento')}</strong></div>
          <div><span>ABERTURA DOS PORTÕES</span><strong>${esc(ev.abertura || 'Consulte o evento')}</strong></div>
          <div><span>DATA DA COMPRA</span><strong>${bought.toLocaleDateString('pt-BR')}</strong></div>
          <div><span>FORMA DE PAGAMENTO</span><strong>${esc(String(ticket.formaPagamento || 'PIX').toUpperCase())}</strong></div>
          <div><span>VALOR DO INGRESSO</span><strong>${money(total)}</strong></div>
          <div><span>NÚMERO DO PEDIDO</span><strong>${esc(ticket.pedido)}</strong></div>
        </div>
        <section class="ticket-buyer"><h2>INFORMAÇÕES DO COMPRADOR</h2><p><b>Nome:</b> ${esc(buyer.nome || 'Não informado')}</p><p><b>E-mail:</b> ${esc(buyer.email || 'Não informado')}</p><p><b>CPF:</b> ${esc(buyer.cpf || 'Não informado')}</p></section>
        <div class="ticket-qr-real"><a href="${validationUrl}" aria-label="Abrir validação do ingresso"><img src="${qrUrl}" alt="QR Code para validação do ingresso"></a><p>${used ? 'Este ingresso já foi utilizado.' : 'Apresente este QR Code na entrada do evento.'}</p></div>
        <div class="ticket-number">CÓDIGO DO INGRESSO: ${esc(ticket.ticketId)}</div>
      </div>
      <div class="ticket-view-actions"><button class="btn" type="button" id="printTicket">IMPRIMIR INGRESSO</button><a class="btn" href="meusingresso.php">VOLTAR AOS MEUS INGRESSOS</a></div>
    </article>`;
    document.getElementById('printTicket')?.addEventListener('click', () => window.print());
  });
})();
