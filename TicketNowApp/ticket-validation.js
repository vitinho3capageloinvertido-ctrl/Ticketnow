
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

/* Validação do QR Code do ingresso pelo servidor TicketNow. */
(() => {
  const esc = value => String(value ?? '—').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const dateBR = value => value ? new Date(value).toLocaleString('pt-BR') : '';
  async function verifyTicket() {
    const root = document.getElementById('validationResult');
    if (!root) return;
    const params = new URLSearchParams(location.search);
    const ticketId = params.get('ticket') || '';
    const chave = params.get('chave') || '';
    if (!ticketId || !chave) {
      root.innerHTML = '<h1>INGRESSO INVÁLIDO</h1><p>O QR Code não possui os dados necessários para validação.</p>';
      return;
    }
    root.innerHTML = '<h1>VERIFICAÇÃO DE INGRESSO</h1><p>Consultando o servidor...</p>';
    try {
      const result = await ticketnowApi('tickets/verify', { ticketId, chave });
      root.innerHTML = `<span class="label">VERIFICAÇÃO TICKETNOW</span><h1>${result.used ? 'INGRESSO JÁ UTILIZADO' : 'INGRESSO AUTÊNTICO'}</h1><span class="ticket-status ${result.used ? 'ticket-used' : ''}">${result.used ? 'UTILIZADO' : 'VÁLIDO PARA ENTRADA'}</span><h2>${esc(result.evento)}</h2><p><b>Setor:</b> ${esc(result.setor)}</p><p>${esc(result.data)} · ${esc(result.local)}</p><p><b>Ingresso:</b> ${esc(result.ticketId)}</p>${result.used ? `<p>Entrada registrada em ${esc(dateBR(result.usedAt))}</p>` : '<p>A validação definitiva é realizada pelo gerente na portaria.</p>'}<div id="checkinControl"></div>`;
      if (result.used) return;
      const admin = await fetch('/api/admin/session', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{}', credentials: 'same-origin' });
      if (admin.ok) {
        const control = document.getElementById('checkinControl');
        if (!control) return;
        control.innerHTML = '<button class="btn" type="button" id="confirmCheckin">CONFIRMAR ENTRADA</button><p id="checkinFeedback" class="form-message"></p>';
        document.getElementById('confirmCheckin').addEventListener('click', async event => {
          if (!confirm('Registrar a entrada e invalidar este ingresso para novas entradas?')) return;
          const button = event.currentTarget;
          button.disabled = true;
          try {
            await ticketnowApi('admin/tickets/checkin', { ticketId, chave });
            root.innerHTML = '<h1>ENTRADA CONFIRMADA</h1><p>O ingresso foi marcado como utilizado e não poderá ser validado novamente.</p>';
          } catch (error) {
            const feedback = document.getElementById('checkinFeedback');
            if (feedback) feedback.textContent = error.message;
            button.disabled = false;
          }
        });
      }
    } catch (error) {
      root.innerHTML = `<h1>QR CODE INVÁLIDO</h1><p>${esc(error.message)}</p><p>Confira se o ingresso é válido e ainda não foi utilizado.</p>`;
    }
  }
  document.addEventListener('DOMContentLoaded', verifyTicket);
})();
