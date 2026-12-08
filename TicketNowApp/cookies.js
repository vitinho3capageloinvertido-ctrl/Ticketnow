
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

/* TicketNow: consentimento de cookies, sem ativar recursos opcionais antes da escolha. */
(function(){
 'use strict';
 const KEY='ticketnow_cookie_consent_v1';
 function read(){try{const x=JSON.parse(localStorage.getItem(KEY));return x&&typeof x.analytics==='boolean'&&typeof x.marketing==='boolean'?x:null;}catch{return null;}}
 function save(analytics,marketing){sessionStorage.setItem('ticketnow_cookie_notice_seen','1');const data={necessary:true,analytics:!!analytics,marketing:!!marketing,updatedAt:new Date().toISOString()};try{localStorage.setItem(KEY,JSON.stringify(data));}catch{}window.dispatchEvent(new CustomEvent('ticketnow:cookie-consent',{detail:data}));closeAll();}
 function closeAll(){document.querySelectorAll('.tn-cookie-banner,.tn-cookie-overlay').forEach(e=>e.remove());}
 function button(label,klass,action){const b=document.createElement('button');b.type='button';b.className='tn-cookie-btn '+(klass||'');b.textContent=label;b.addEventListener('click',action);return b;}
 function manage(){closeAll();const current=read()||{analytics:false,marketing:false};const overlay=document.createElement('div');overlay.className='tn-cookie-overlay';const modal=document.createElement('section');modal.className='tn-cookie-modal';modal.setAttribute('role','dialog');modal.setAttribute('aria-modal','true');modal.setAttribute('aria-label','Gerenciar cookies');
 const title=document.createElement('h2');title.textContent='Preferências de privacidade';modal.append(title);
 const intro=document.createElement('p');intro.textContent='Escolha quais categorias opcionais deseja permitir. Cookies essenciais são necessários para o funcionamento do site.';modal.append(intro);
 function choice(title,description,checked,disabled){const row=document.createElement('label');row.className='tn-cookie-choice';const info=document.createElement('span');const strong=document.createElement('strong');strong.textContent=title;const small=document.createElement('small');small.textContent=description;info.append(strong,small);const input=document.createElement('input');input.type='checkbox';input.checked=checked;input.disabled=disabled;row.append(info,input);modal.append(row);return input;}
 choice('Essenciais','Necessários para funcionalidades básicas, autenticação e carrinho.',true,true);
 const analytics=choice('Análise','Permite medir o uso do site, caso ferramentas de análise sejam adicionadas.',current.analytics,false);
 const marketing=choice('Marketing','Permite recursos de publicidade personalizada, caso sejam adicionados.',current.marketing,false);
 const actions=document.createElement('div');actions.className='tn-cookie-actions';actions.append(button('Recusar opcionais','',()=>save(false,false)),button('Salvar escolhas','primary',()=>save(analytics.checked,marketing.checked)));modal.append(actions);overlay.append(modal);document.body.append(overlay);}
 function banner(){if(sessionStorage.getItem('ticketnow_cookie_notice_seen')==='1')return;const el=document.createElement('section');el.className='tn-cookie-banner';el.setAttribute('role','region');el.setAttribute('aria-label','Aviso de cookies');const info=document.createElement('div');const h=document.createElement('h2');h.textContent='Sua privacidade importa';const p=document.createElement('p');p.textContent='Usamos armazenamento essencial para o funcionamento do TicketNow. Você pode aceitar ou recusar categorias opcionais e gerenciar suas preferências a qualquer momento.';info.append(h,p);const actions=document.createElement('div');actions.className='tn-cookie-actions';actions.append(button('Recusar','',()=>save(false,false)),button('Gerenciar','',manage),button('Aceitar todos','primary',()=>save(true,true)));el.append(info,actions);document.body.append(el);}
 function addFooterControl(){const footer=document.querySelector('footer');if(!footer)return;const p=document.createElement('p');p.style.cssText='text-align:center;margin:12px 0;font-size:13px';const a=document.createElement('button');a.type='button';a.className='tn-cookie-manage-link';a.textContent='Gerenciar cookies';a.addEventListener('click',manage);p.append(a);footer.append(p);}
 function init(){addFooterControl();banner();}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
 window.TicketNowCookies={getConsent:read,openPreferences:manage};
})();
