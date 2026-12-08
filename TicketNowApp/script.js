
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

const money = v => Number(v || 0).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
function qs(name) { return new URLSearchParams(location.search).get(name) }
function go(url) { location.href = url }
function totalWithServiceFee(subtotal) {
  const value = Number(subtotal || 0);
  return value + (value * 0.07);
}
function continuarPagamento(event) {
  if (event) event.preventDefault();
  const notice = document.getElementById('paymentMethodAlert');
  const warn = message => { if(notice){notice.textContent=message;notice.style.display='block';} };
  const cart = getCart();
  if(!cart.length){warn('Sua sacola está vazia. Escolha um ingresso antes de continuar.');return false;}
  const selected = document.querySelector('input[name="paymentMethod"]:checked');
  if(!selected){warn('Selecione PIX ou cartão de crédito para continuar.');return false;}
  const form = document.getElementById('clientForm');
  if(!form || !form.reportValidity()){warn('Preencha corretamente todos os dados do cliente.');return false;}
  const fields = form.querySelectorAll('input');
  const client={nome:fields[0].value.trim(), cpf:onlyDigits(fields[1].value,11),email:fields[2].value.trim(),telefone:onlyDigits(fields[3].value,11)};
  if(client.nome.length<3||!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(client.email)||!/^\d{11}$/.test(client.cpf)||!/^\d{10,11}$/.test(client.telefone)){
    warn('Confira nome, CPF, e-mail e telefone antes de continuar.');return false;
  }
  sessionStorage.setItem('ticketnow_client_data',JSON.stringify(client));
  if(!isLoggedIn()){
    sessionStorage.setItem('ticketnow_after_login','pagamento.php');
    go('login.php');return false;
  }
  const total=totalWithServiceFee(cart.reduce((sum,item)=>sum+Number(item.preco)*Number(item.qtd),0));
  sessionStorage.setItem('ticketnow_payment_pending','1');
  sessionStorage.removeItem('ticketnow_payment_complete');
  sessionStorage.setItem('ticketnow_payment_method',selected.value);
  sessionStorage.setItem('ticketnow_payment_total',String(total));
  go((selected.value==='pix'?'pix.php':'credito.php')+'?total='+encodeURIComponent(total));
  return false;
}

const EVENTS = {
  1: { nome: "SHOW NACIONAL", data: "20 SET", local: "JD EUROPA - SP", preco: 89.90, classificacao: "+16", duracao: "8 horas", abertura: "20:00", img: "https://i.imgur.com/oIWvEEu.jpeg", maps: "https://www.google.com/maps/search/?api=1&query=Espaco+Jardim+Europa+Sao+Paulo", descricao: "Uma noite de musica, energia e grandes momentos, reunindo atracoes nacionais em uma experiencia pensada para quem quer aproveitar cada instante.", destaques: ["Atracoes nacionais e clima de festival", "Abertura dos portoes as 20:00", "Experiencia digital e ingresso pratico"] },
  2: { nome: "STAND UP COMEDY", data: "22 SET", local: "PINHEIROS - SP", preco: 89.90, classificacao: "+10", duracao: "3 horas", abertura: "18:00", img: "https://i.imgur.com/hUmnZBS.jpeg", maps: "https://www.google.com/maps/search/?api=1&query=Pinheiros+Sao+Paulo", descricao: "Uma noite leve e divertida para reunir amigos, rir e aproveitar uma programacao de humor em um ambiente descontraido.", destaques: ["Humor e entretenimento ao vivo", "Programacao para curtir com amigos", "Abertura dos portoes as 18:00"] },
  3: { nome: "MC IG", data: "20 OUT", local: "BLUMENAU - SC", preco: 129.90, classificacao: "+18", duracao: "5 horas", abertura: "19:00", img: "https://i.imgur.com/ZcefrRq.jpeg", maps: "https://www.google.com/maps/search/?api=1&query=Blumenau+Santa+Catarina", descricao: "Uma noite de musica urbana e muita energia, preparada para quem quer viver o show de perto e aproveitar uma experiencia intensa.", destaques: ["Show com alta energia", "Experiencia para o publico +18", "Abertura dos portoes as 19:00"] },
  4: { nome: "TURMA DO PAGODE", data: "29 OUT", local: "BARRA DA TIJUCA - RJ", preco: 79.90, classificacao: "+14", duracao: "4 horas", abertura: "18:00", img: "https://i.imgur.com/U6wHhDt.jpeg", maps: "https://www.google.com/maps/search/?api=1&query=Barra+da+Tijuca+Rio+de+Janeiro", descricao: "Uma noite para cantar, curtir e aproveitar o melhor do pagode, com uma atmosfera descontraida e feita para celebrar com quem voce gosta.", destaques: ["Pagode e entretenimento ao vivo", "Clima descontraido para grupos", "Abertura dos portoes as 18:00"] }
};
// Catálogo público: só inclui eventos ativos. O painel vê também os inativos.
let hiddenDefaultIds=new Set();
let catalogLoaded=false;
let adminManagedEvents=[];
let adminEventIndex={};
let adminClients=[];
const EVENT_CATEGORIES=['Funk','Pagode','Sertanejo','Rap e Trap','Pop','Forró','Eletrônica','Samba','Rock','Comédia','Shows','Outros'];
function eventCategory(ev){return ev?.categoria||({1:'Shows',2:'Comédia',3:'Funk',4:'Pagode'})[ev?.id]||'Shows';}
function eventNameForOrder(order){return order.eventoNome||order.eventoResumo?.nome||adminEventIndex[order.evento]?.nome||EVENTS[order.evento]?.nome||'Evento';}
function eventCategoryForOrder(order){return order.eventoCategoria||order.eventoResumo?.categoria||adminEventIndex[order.evento]?.categoria||eventCategory(EVENTS[order.evento]);}
function saleStatus(order){return String(order.status||'CONFIRMADO').toUpperCase();}
function salePaid(order){return saleStatus(order)==='CONFIRMADO';}
function saleStatusLabel(order){return ({CONFIRMADO:'PAGO',CANCELADO:'CANCELADO',PENDENTE:'PENDENTE',ESTORNADO:'ESTORNADO',RECUSADO:'RECUSADO',RECUSADA:'RECUSADA'})[saleStatus(order)]||saleStatus(order);}
function statusHtml(order){const status=saleStatus(order);return `<b class="sales-status status-${ticketHtmlEscape(status.toLowerCase())}">${ticketHtmlEscape(saleStatusLabel(order))}</b>`;}
function saleAmount(order){return Number(order.preco||0)*Number(order.qtd||1);}
function saleRow(order, useTime=false){const c=order.cliente||{};return `<div class="sales-row"><span>#${ticketHtmlEscape(order.pedido||'-')}</span><span>${ticketHtmlEscape(eventNameForOrder(order))}</span><span>${ticketHtmlEscape(c.nome||'Cliente')}</span><span>${Number.isFinite(purchaseDate(order).getTime())?purchaseDate(order).toLocaleString('pt-BR',useTime?{}:{day:'2-digit',month:'2-digit',year:'numeric'}):'-'}</span><span>${money(saleAmount(order))}</span>${statusHtml(order)}</div>`;}

async function loadPublishedEvents(){
  try {
    const response=await fetch('/api/events',{cache:'no-store'});
    if(!response.ok)throw new Error('Não foi possível consultar os eventos ativos.');
    const data=await response.json();
    Object.keys(EVENTS).filter(id=>Number(id)>4).forEach(id=>delete EVENTS[id]);
    hiddenDefaultIds=new Set((data.hiddenDefaultIds||[]).map(Number));
    for(const ev of data.defaultEvents||[]){if(ev.id>=1&&ev.id<=4)EVENTS[ev.id]=ev;}
    for(const ev of data.events||[]){
      if(Number.isInteger(ev.id)&&ev.id>=5&&ev.status!=='inactive')EVENTS[ev.id]=ev;
    }
    catalogLoaded=true;
    removeUnavailableCartItems();
  }catch(error){console.warn('Eventos do servidor indisponíveis:',error.message);}
}
function isEventAvailable(id){
  const number=Number(id);
  return !!EVENTS[number]&&!hiddenDefaultIds.has(number);
}
function removeUnavailableCartItems(){
  if(!catalogLoaded)return;
  const old=getCart(),valid=old.filter(item=>isEventAvailable(item.evento));
  if(valid.length!==old.length){
    setCart(valid);
    sessionStorage.setItem('ticketnow_removed_unavailable_events','1');
  }
}
const HOME_EVENTS_INITIAL = 8;
const HOME_EVENTS_PAGE = 8;
let homeVisibleLimit = HOME_EVENTS_INITIAL;
let requestedHomeCategory = new URLSearchParams(window.location.search).get('categoria');

function renderPublishedEvents(){
  const container=document.getElementById('categorias');if(!container)return;
  container.querySelectorAll('.event-card[data-created-event]').forEach(el=>el.remove());
  const live=Object.entries(EVENTS).filter(([id,ev])=>!hiddenDefaultIds.has(Number(id))&&!!ev);
  const categorySelect=document.getElementById('homeCategory');
  if(categorySelect){
    // Mantém todas as categorias mesmo que uma delas esteja temporariamente sem eventos.
    const selected=requestedHomeCategory!==null?requestedHomeCategory:categorySelect.value;
    const extras=live.map(([,ev])=>eventCategory(ev)).filter(c=>!EVENT_CATEGORIES.includes(c));
    const opts=[...EVENT_CATEGORIES,...new Set(extras)].sort((a,b)=>a.localeCompare(b,'pt-BR'));
    categorySelect.innerHTML='<option value="all">Todas as categorias</option>'+opts.map(c=>`<option value="${ticketHtmlEscape(c)}">${ticketHtmlEscape(c)}</option>`).join('');
    categorySelect.value=opts.includes(selected)?selected:'all';
    requestedHomeCategory=null;
  }
  const search=(document.getElementById('homeSearch')?.value||'').trim().toLocaleLowerCase('pt-BR');
  const category=categorySelect?.value||'all';
  const start=document.getElementById('homeStart')?.value||'';
  const end=document.getElementById('homeEnd')?.value||'';
  const matches=ev=>(!search||[ev.nome,ev.local,eventCategory(ev)].join(' ').toLocaleLowerCase('pt-BR').includes(search))&&
    (category==='all'||eventCategory(ev)===category)&&(!start||ev.dataEvento>=start)&&(!end||ev.dataEvento<=end);
  const filtered=live.filter(([,ev])=>matches(ev));
  const visible=filtered.slice(0,homeVisibleLimit);
  const visibleIds=new Set(visible.map(([id])=>Number(id)));
  for(let id=1;id<=4;id++){
    const anchor=container.querySelector(`a[href="detalhesevento${id}.php"]`);
    const card=anchor?.closest('.event-card');if(!card)continue;
    const ev=EVENTS[id];card.hidden=!visibleIds.has(id);
    if(!card.hidden&&ev){
      const img=card.querySelector('.event-img img');if(img){img.src=ev.img;img.alt=ev.nome;}
      const h3=card.querySelector('h3');if(h3)h3.textContent=ev.nome;
      const description=card.querySelector('p');if(description)description.textContent=ev.data+' - '+ev.local;
    }
  }
  for(const [id,ev] of visible.filter(([id])=>Number(id)>=5)){
    const card=document.createElement('article');card.className='event-card';card.dataset.createdEvent=id;
    card.innerHTML=`<div class="event-img"><img class="image-slot" src="${ticketHtmlEscape(ev.img)}" alt="${ticketHtmlEscape(ev.nome)}" loading="lazy"></div>
      <span class="event-category-chip">${ticketHtmlEscape(eventCategory(ev))}</span>
      <h3>${ticketHtmlEscape(ev.nome)}</h3><p>${ticketHtmlEscape(ev.data+' - '+ev.local)}</p>
      <a class="btn" href="detalhesevento.php?evento=${id}">VER</a>`;
    container.appendChild(card);
  }
  const showing=visible.length,total=filtered.length;
  const result=document.getElementById('homeResultCount');
  if(result)result.textContent=total?`Exibindo ${showing} de ${total} ${total===1?'evento':'eventos'}`:'Nenhum evento encontrado';
  const loadWrap=document.getElementById('homeLoadMoreWrap');
  if(loadWrap)loadWrap.hidden=showing>=total;
  container.querySelector('.events-empty')?.remove();
  if(!total){const empty=document.createElement('p');empty.className='events-empty';empty.textContent='Nenhum evento encontrado. Altere os filtros para ver mais opções.';container.appendChild(empty);}
  document.querySelectorAll('.nav-category-menu [data-category]').forEach(link=>{
    if(link.dataset.category===category)link.setAttribute('aria-current','true');
    else link.removeAttribute('aria-current');
  });
}
function setupHomeFilters(){
  const fields=['homeSearch','homeCategory','homeStart','homeEnd'];
  for(const id of fields){
    const input=document.getElementById(id);if(!input)continue;
    const eventType=id==='homeSearch'?'input':'change';
    input.addEventListener(eventType,()=>{
      homeVisibleLimit=HOME_EVENTS_INITIAL;
      // A categoria escolhida também fica no endereço para compartilhar o filtro.
      if(id==='homeCategory'){
        const url=new URL(window.location.href);
        if(input.value!=='all')url.searchParams.set('categoria',input.value);
        else url.searchParams.delete('categoria');
        history.replaceState(null,'',url.pathname+url.search+url.hash);
      }
      renderPublishedEvents();
    });
  }
  document.getElementById('homeClearFilters')?.addEventListener('click',()=>{
    for(const id of fields){const input=document.getElementById(id);if(input)input.value=id==='homeCategory'?'all':'';}
    const url=new URL(window.location.href);url.searchParams.delete('categoria');
    history.replaceState(null,'',url.pathname+url.search+url.hash);
    homeVisibleLimit=HOME_EVENTS_INITIAL;
    renderPublishedEvents();
  });
  document.getElementById('homeLoadMore')?.addEventListener('click',()=>{
    homeVisibleLimit+=HOME_EVENTS_PAGE;
    renderPublishedEvents();
  });
}
function setupNavigationCategories(){
  const dropdowns=document.querySelectorAll('.nav-categories');
  if(!dropdowns.length)return;
  document.addEventListener('click',event=>{
    for(const dropdown of dropdowns){
      if(dropdown.open&&!dropdown.contains(event.target))dropdown.open=false;
    }
  });
  document.addEventListener('keydown',event=>{
    if(event.key==='Escape')for(const dropdown of dropdowns)dropdown.open=false;
  });
}
async function loadAdminEventList(){
  const response=await fetch('/api/admin/events/list',{
    method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:'{}',cache:'no-store'
  });
  const data=await response.json();
  if(response.status===401){location.replace('admin-login.php');return;}
  if(!response.ok)throw new Error(data.error||'Não foi possível carregar a lista de eventos.');
  adminManagedEvents=(data.events||[]).map(ev=>ev.original?{...EVENTS[ev.id],...ev}:ev);
  renderAdminEventList();
}
function eventDetailLink(id){return Number(id)>4?'detalhesevento.php?evento='+id:'detalhesevento'+id+'.php';}
function eventPrices(ev){return [
  ['PISTA',Number(ev.setores?.['PISTA']??ev.preco)],
  ['VIP INTENSE',Number(ev.setores?.['VIP INTENSE']??(ev.preco*1.5)).toFixed(2)],
  ['CAMAROTE',Number(ev.setores?.['CAMAROTE']??(ev.preco*2)).toFixed(2)]
];}
function setupTicketFields(){
  const digits=(input,max)=>input.value.replace(/\D/g,'').slice(0,max);
  document.querySelectorAll('#cadastroCpf,#clientCpf,#holderDocument').forEach(input=>{
    const format=()=>{const d=digits(input,11);input.value=[d.slice(0,3),d.slice(3,6),d.slice(6,9)].filter(Boolean).join('.')+(d.length>9?'-'+d.slice(9):'');input.setCustomValidity('');};
    input.addEventListener('input',format);
    input.addEventListener('blur',()=>input.setCustomValidity(digits(input,11).length===11?'':'Informe os 11 dígitos do CPF.'));
  });
  document.querySelectorAll('[data-mask="phone"]').forEach(input=>input.addEventListener('input',()=>{
    const d=digits(input,11);input.value=d.length>2?'('+d.slice(0,2)+') '+d.slice(2,d.length>10?7:6)+(d.length>(d.length>10?7:6)?'-'+d.slice(d.length>10?7:6):''):d.length?'('+d:'';
  }));
  document.querySelectorAll('[data-mask="card"]').forEach(input=>input.addEventListener('input',()=>{
    input.value=digits(input,16).replace(/(.{4})/g,'$1 ').trim();
  }));
  document.querySelectorAll('[data-mask="expiry"]').forEach(input=>input.addEventListener('input',()=>{
    const d=digits(input,4);input.value=d.length>2?d.slice(0,2)+'/'+d.slice(2):d;
    input.setCustomValidity('');
  }));
  document.querySelectorAll('[data-mask="cvv"]').forEach(input=>input.addEventListener('input',()=>input.value=digits(input,4)));
  document.querySelectorAll('input[inputmode="numeric"]:not(#cadastroCpf):not(#clientCpf):not(#holderDocument):not([data-mask])').forEach(input=>input.addEventListener('input',()=>input.value=input.value.replace(/\D/g,'')));
}
function setupCreateEvent(){
  const form=document.getElementById('createEventForm');if(!form)return;
  const status=document.getElementById('eventCreateStatus');
  const photo=document.getElementById('newEventImage');
  const photoUrl=document.getElementById('newEventImageUrl');
  const preview=document.getElementById('eventUploadPreview');
  const coverIds=['newEventCardImage','newEventDetailImage'];
  let activeObjectUrl='',editingId=0,editingImage='';
  const previewImages=[preview,...coverIds.map(id=>document.getElementById(id))];
  const updatePicture=()=>{
    if(activeObjectUrl){URL.revokeObjectURL(activeObjectUrl);activeObjectUrl='';}
    const file=photo.files[0];
    const url=file?(activeObjectUrl=URL.createObjectURL(file)):(/^https:\/\//i.test(photoUrl.value.trim())?photoUrl.value.trim():editingImage);
    previewImages.forEach(img=>{
      if(url){img.src=url;img.hidden=false;}
      else{img.hidden=true;img.removeAttribute('src');}
      if(img!==preview)img.parentElement.classList.toggle('has-preview',!!url);
    });
  };
  photo.addEventListener('change',updatePicture);
  photoUrl.addEventListener('input',updatePicture);
  const updateText=()=>{
    const name=form.elements.nome.value.trim()||'NOME DO EVENTO';
    const date=form.elements.dataEvento.value;
    const dateParts=date.split('-');
    const monthNames=['JAN','FEV','MAR','ABR','MAI','JUN','JUL','AGO','SET','OUT','NOV','DEZ'];
    const dateLabel=dateParts.length===3?(dateParts[2]+' '+monthNames[Number(dateParts[1])-1]):'DATA';
    const summary=dateLabel+' - '+(form.elements.local.value.trim()||'LOCAL DO EVENTO');
    document.getElementById('newEventCardName').textContent=name;
    document.getElementById('newEventDetailName').textContent=name;
    document.getElementById('newEventCardDetails').textContent=summary;
    document.getElementById('newEventDetailPlace').textContent=summary;
  };
  form.elements.nome.addEventListener('input',updateText);
  form.elements.local.addEventListener('input',updateText);
  form.elements.dataEvento.addEventListener('change',updateText);
  updateText();
  window.addEventListener('pagehide',()=>{if(activeObjectUrl)URL.revokeObjectURL(activeObjectUrl);});
  const submit=document.getElementById('saveNewEvent');
  const cancel=document.getElementById('cancelEventEdit');
  const heading=document.getElementById('eventFormHeading');
  const resetEdit=()=>{
    editingId=0;editingImage='';form.reset();photo.value='';photoUrl.value='';
    submit.textContent='PUBLICAR EVENTO';heading.textContent='Informações do evento';
    cancel.hidden=true;updatePicture();updateText();
  };
  cancel.addEventListener('click',()=>{resetEdit();status.textContent='Edição cancelada.';status.className='event-create-status';});
  window.startEditEvent=ev=>{
    if(!ev)return;
    editingId=Number(ev.id);editingImage=ev.img||'';form.reset();
    for(const key of ['nome','categoria','local','descricao','dataEvento','dataFim','horaFim','abertura','duracao','classificacao']){
      if(form.elements[key])form.elements[key].value=ev[key]||'';
    }
    // Campo de endereço original não é substituído indevidamente pelo link inteiro do Maps.
    form.elements.mapAddress.value=ev.mapAddress||ev.local||'';
    document.getElementById('newEventPrice').value=Number(ev.setores?.['PISTA']??ev.preco).toFixed(2);
    document.getElementById('newEventVip').value=Number(ev.setores?.['VIP INTENSE']??ev.preco*1.5).toFixed(2);
    document.getElementById('newEventCamarote').value=Number(ev.setores?.['CAMAROTE']??ev.preco*2).toFixed(2);
    photo.value='';photoUrl.value='';
    heading.textContent='Editando: '+ev.nome;
    submit.textContent='SALVAR ALTERAÇÕES';cancel.hidden=false;
    updatePicture();updateText();
    status.className='event-create-status';status.textContent='Editando evento: '+ev.nome+'. As alterações serão aplicadas somente após salvar.';
    form.scrollIntoView({behavior:'smooth',block:'start'});
  };
  const moneyValue=id=>Number(document.getElementById(id).value.replace(',','.'));
  const readImage=file=>new Promise((resolve,reject)=>{const reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=()=>reject(new Error('Não foi possível ler a imagem.'));reader.readAsDataURL(file);});
  form.addEventListener('submit',async event=>{
    event.preventDefault();if(!form.reportValidity())return;
    const button=document.getElementById('saveNewEvent');status.textContent=editingId?'Salvando alterações...':'Publicando evento...';status.className='event-create-status';
    button.disabled=true;
    try{
      const file=photo.files[0];if(!editingId&&!file&&!photoUrl.value.trim())throw new Error('Selecione uma imagem ou informe o link da imagem.');
      if(file&&(file.size>4*1024*1024||!['image/jpeg','image/png','image/webp'].includes(file.type)))throw new Error('A imagem deve ser JPG, PNG ou WEBP com até 4 MB.');
      const payload={nome:form.elements.nome.value.trim(),local:form.elements.local.value.trim(),descricao:form.elements.descricao.value.trim(),
        dataEvento:form.elements.dataEvento.value,dataFim:form.elements.dataFim.value,horaFim:form.elements.horaFim.value,
        abertura:form.elements.abertura.value,duracao:form.elements.duracao.value.trim(),
        classificacao:form.elements.classificacao.value,categoria:form.elements.categoria.value,mapAddress:form.elements.mapAddress.value.trim(),
        preco:moneyValue('newEventPrice'),precoVip:moneyValue('newEventVip'),precoCamarote:moneyValue('newEventCamarote'),
        imageUrl:photoUrl.value.trim(),imageData:file?await readImage(file):'',id:editingId||undefined};
      const wasEditing=!!editingId;
      const response=await fetch(wasEditing?'/api/admin/events/edit':'/api/admin/events/create',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify(payload)});
      const result=await response.json();if(!response.ok)throw new Error(result.error||'Não foi possível publicar o evento.');
      status.className='event-create-status success';
      const active=result.event.status==='active';
      status.textContent=(wasEditing?'Alterações salvas. ':'Evento cadastrado. ')+(active?'O evento está visível aos clientes.':'O evento está inativo (data encerrada ou inativação manual).');
      resetEdit();
      await loadPublishedEvents();await loadAdminEventList();
    }catch(err){status.className='event-create-status error';status.textContent=err.message;}
    finally{button.disabled=false;}
  });
  loadAdminEventList().catch(error=>{status.className='event-create-status error';status.textContent=error.message;});
}
function renderAdminEventList(){
  const area=document.getElementById('publishedEvents');if(!area)return;
  const all=adminManagedEvents;
  const category=document.getElementById('eventAdminCategory')?.value||'all';
  const statusFilter=document.getElementById('eventAdminStatus')?.value||'all';
  const start=document.getElementById('eventAdminStart')?.value||'';
  const end=document.getElementById('eventAdminEnd')?.value||'';
  const search=(document.getElementById('eventAdminSearch')?.value||'').toLocaleLowerCase('pt-BR').trim();
  const enabled=all.filter(e=>e.status!=='inactive').length;
  const events=all.filter(ev=>(category==='all'||eventCategory(ev)===category)&&
    (statusFilter==='all'||(ev.status==='active'?'active':'inactive')===statusFilter)&&
    (!start||ev.dataEvento>=start)&&(!end||ev.dataEvento<=end)&&
    (!search||[ev.nome,ev.local,eventCategory(ev)].join(' ').toLocaleLowerCase('pt-BR').includes(search)));

  const summary=document.getElementById('managedEventsCount');
  if(summary)summary.textContent=`${all.length} evento(s) · ${enabled} ativo(s) · ${all.length-enabled} inativo(s) · ${events.length} no filtro`;
  area.innerHTML=events.length?events.map(ev=>{
    const active=ev.status!=='inactive';
    const id=Number(ev.id);
    return `<div class="published-row ${active?'':'published-inactive'}" data-event-id="${id}">
      <img src="${ticketHtmlEscape(ev.img||'')}" alt="Capa de ${ticketHtmlEscape(ev.nome)}" loading="lazy">
      <div class="published-row-body"><strong>${ticketHtmlEscape(ev.nome)}</strong>
        <small>${ticketHtmlEscape(eventCategory(ev)+' · '+(ev.dataEvento||ev.data||'')+' · '+(ev.local||'Evento original do site'))}</small>
        <span class="event-status-chip ${active?'event-status-active':'event-status-inactive'}">${active?(ev.expired&&ev.manualReactivation?'ATIVO MANUALMENTE':'ATIVO'):(ev.expired&&ev.manualStatus==='active'?'ENCERRADO AUTOMATICAMENTE':'INATIVO')}</span>
      </div>
      <div class="published-actions">
        ${active?`<a class="btn published-view" href="${eventDetailLink(id)}" target="_blank" rel="noopener noreferrer">VISUALIZAR</a>`:''}
        <button type="button" class="btn published-edit" data-event-action="edit" data-id="${id}">EDITAR</button>
        <button type="button" class="btn published-toggle" data-event-action="status" data-id="${id}" data-next-status="${active?'inactive':'active'}">${active?'INATIVAR':'REATIVAR'}</button>
        <button type="button" class="btn published-delete" data-event-action="delete" data-id="${id}">EXCLUIR</button>
      </div>
    </div>`;
  }).join(''):'<p class="muted-copy">Nenhum evento cadastrado. Use o formulário acima para publicar.</p>';
  area.querySelectorAll('button[data-event-action]').forEach(button=>button.addEventListener('click',async()=>{
    const id=Number(button.dataset.id),action=button.dataset.eventAction;
    const ev=adminManagedEvents.find(item=>Number(item.id)===id);
    if(!ev)return;
    if(action==='edit'){window.startEditEvent?.(ev);return;}
    const active=ev.status!=='inactive';
    const message=action==='delete'
      ?`Excluir permanentemente o evento "${ev.nome}" do catálogo? Ele não poderá ser reativado. Ingressos já comprados continuarão no histórico.`
      :active?`Inativar "${ev.nome}"? O evento deixará de aparecer para os clientes e novas compras serão bloqueadas.`
        :ev.expired?`Reativar "${ev.nome}" mesmo após o encerramento? Ele voltará a aparecer para os clientes e poderá receber compras, mantendo a data antiga.`
        :`Reativar "${ev.nome}"? Ele voltará a aparecer no site e poderá receber compras.`;
    if(!window.confirm(message))return;
    const status=document.getElementById('eventManageStatus');
    area.querySelectorAll('button[data-event-action]').forEach(btn=>btn.disabled=true);
    if(status){status.textContent='Salvando alteração...';status.className='event-create-status';}
    try{
      const endpoint=action==='delete'?'delete':'status';
      const payload=action==='delete'?{id}:{id,status:button.dataset.nextStatus};
      const response=await fetch('/api/admin/events/'+endpoint,{
        method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify(payload)
      });
      const result=await response.json();
      if(!response.ok)throw new Error(result.error||'Não foi possível modificar o evento.');
      await loadPublishedEvents();await loadAdminEventList();
      if(status){status.className='event-create-status success';status.textContent=action==='delete'?'Evento excluído do catálogo.':active?'Evento inativado e ocultado do site dos clientes.':(ev.expired?'Evento reativado manualmente, mesmo com a data passada. Disponível no site.':'Evento reativado e disponível no site.');}
    }catch(error){
      if(status){status.className='event-create-status error';status.textContent=error.message;}
      renderAdminEventList();
    }
  }));
}
function getCart() {
  try {
    const saved = localStorage.getItem("ticketnow_cart");
    if (saved) return JSON.parse(saved);
    const legacy = sessionStorage.getItem("ticketnow_cart");
    if (legacy) {
      localStorage.setItem("ticketnow_cart", legacy);
      return JSON.parse(legacy);
    }
    return [];
  } catch (e) { return [] }
}
function setCart(items) {
  localStorage.setItem("ticketnow_cart", JSON.stringify(items));
  sessionStorage.setItem("ticketnow_cart", JSON.stringify(items));
}
function cartCount() { return getCart().reduce((n, i) => n + Number(i.qtd || 0), 0) }
function updateBagCount() { document.querySelectorAll(".bag-count").forEach(e => e.textContent = cartCount()) }
function showToast(text) { let t = document.querySelector(".cart-toast"); if (!t) { t = document.createElement("div"); t.className = "cart-toast"; document.body.appendChild(t) } t.innerHTML = '<span class="toast-check">✓</span><span>' + text + '</span>'; t.classList.remove("show"); void t.offsetWidth; t.classList.add("show"); setTimeout(() => t.classList.remove("show"), 2600) }
function flyToBag() { const source = document.querySelector(".add-to-cart-source"); const bag = document.querySelector(".bag-icon"); if (!source || !bag) return; const a = source.getBoundingClientRect(), b = bag.getBoundingClientRect(), fly = document.createElement("div"); fly.className = "fly-ticket"; fly.textContent = "🎟"; fly.style.left = (a.left + a.width / 2) + "px"; fly.style.top = (a.top + a.height / 2) + "px"; document.body.appendChild(fly); requestAnimationFrame(() => { fly.style.left = (b.left + b.width / 2) + "px"; fly.style.top = (b.top + b.height / 2) + "px"; fly.style.transform = "translate(-50%,-50%) scale(.35)"; fly.style.opacity = "0" }); setTimeout(() => fly.remove(), 750) }
function addItemsToCart(items) { const cart = getCart(); items.forEach(newItem => { const same = cart.find(i => Number(i.evento) === Number(newItem.evento) && i.setor === newItem.setor); if (same) same.qtd += newItem.qtd; else cart.push(newItem) }); setCart(cart) }

// Evento selecionado: funciona sem PHP e sem banco de dados.
// O ID fica salvo durante a navegacao para que a pagina de setores e o carrinho
// saibam automaticamente qual evento o comprador escolheu.
function getSelectedEventId() {
  const fromUrl = qs("evento");
  const fromPage = window.DETALHE_EVENTO_ID;
  const saved = sessionStorage.getItem("ticketnow_selected_event");
  const id = Number(fromUrl || fromPage || saved || 1);
  return isEventAvailable(id) ? id : (catalogLoaded?0:1);
}
function saveSelectedEvent(id) {
  id = Number(id);
  if (isEventAvailable(id)) sessionStorage.setItem("ticketnow_selected_event", String(id));
  return id;
}


function currentSessionToken() { return sessionStorage.getItem("ticketnow_auth_token") || ""; }
function isLoggedIn() { return sessionStorage.getItem("ticketnow_logged_in") === "1" && !!currentSessionToken(); }
function getCurrentUser() {
  return {
    nome: sessionStorage.getItem("ticketnow_user_name") || "Cliente TicketNow",
    email: sessionStorage.getItem("ticketnow_user_email") || "",
    cpf: sessionStorage.getItem("ticketnow_user_cpf") || ""
  };
}
function clearClientSession() {
  ["ticketnow_logged_in", "ticketnow_auth_token", "ticketnow_user_name", "ticketnow_user_email", "ticketnow_user_cpf", "ticketnow_password"].forEach(key => sessionStorage.removeItem(key));
}
async function ticketnowApi(route, data={}) {
  const res=await fetch("/api/"+route, {
    method:"POST",
    headers:{"Content-Type":"application/json", ...(currentSessionToken()?{"Authorization":"Bearer "+currentSessionToken()}:{})},
    body:JSON.stringify(data), cache:"no-store"
  });
  let result={};try{result=await res.json();}catch(e){}
  if(!res.ok){
    if(res.status===401 && route!=="login" && route!=="register") clearClientSession();
    throw new Error(result.error || "Não foi possível completar a solicitação.");
  }
  return result;
}
function ownedLegacyTickets() {
  if (!isLoggedIn()) return [];
  const u=getCurrentUser();
  return getPurchases().filter(it=>{
    const c=it.cliente||{};
    return (u.email && String(c.email||"").trim().toLowerCase()===u.email.trim().toLowerCase()) ||
           (u.cpf && String(c.cpf||"").replace(/\D/g,"")===String(u.cpf).replace(/\D/g,""));
  });
}
function ticketHtmlEscape(value) {
  return String(value??"").replace(/[&<>"']/g, c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
}
function daysUntilEvent(date){
  if(!/^\\d{4}-\\d{2}-\\d{2}$/.test(String(date||'')))return -999;
  const parts=Object.fromEntries(new Intl.DateTimeFormat('en-CA',{timeZone:'America/Sao_Paulo',year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(new Date()).map(p=>[p.type,p.value]));
  const today=new Date(`${parts.year}-${parts.month}-${parts.day}T12:00:00Z`);
  return Math.floor((new Date(date+'T12:00:00Z')-today)/86400000);
}
async function getOwnedTickets() {
  if(!isLoggedIn()) return [];
  const response=await ticketnowApi("tickets/list");
  // A titularidade e a validação dos ingressos são controladas pelo servidor.
  return Array.isArray(response.tickets)?response.tickets:[];
}
function updateProfileLink() {
  document.querySelectorAll(".profile-button").forEach(a => {
    a.href = isLoggedIn() ? "painelcliente.php" : "login.php";
    a.setAttribute("aria-label", isLoggedIn() ? "Minha conta" : "Entrar ou criar conta");
  });
}
function renderClientAccount() {
  const box = document.getElementById("accountInfo");
  if (!box) return;
  if (!isLoggedIn()) {
    box.innerHTML = '<div class="account-empty"><h2>VOCE NAO ESTA LOGADO</h2><p>Entre na sua conta para visualizar seus dados.</p><a class="btn" href="login.php">ENTRAR</a></div>';
    return;
  }
  const u = getCurrentUser();
  box.innerHTML = `
    <div class="account-profile">
      <div class="account-avatar">${(u.nome || "C").trim().charAt(0).toUpperCase()}</div>
      <div><span class="account-label">MINHA CONTA</span><h2>${u.nome}</h2><p>Conta do comprador TicketNow</p></div>
    </div>
    <div class="account-data-grid">
      <div><small>NOME COMPLETO</small><strong>${u.nome}</strong></div>
      <div><small>E-MAIL</small><strong>${u.email}</strong></div>
      <div><small>CPF</small><strong>${u.cpf}</strong></div>
    </div>
    <div class="account-actions"><a class="btn" href="meusingresso.php">MEUS INGRESSOS</a><button class="btn account-logout" type="button" id="clientLogout">SAIR DA CONTA</button></div>`;
  const logout = document.getElementById("clientLogout");
  if (logout) logout.addEventListener("click", async () => {
    try { await ticketnowApi("logout"); } catch(e) { /* Sessao local tambem sera encerrada. */ }
    clearClientSession();
    go("index.php");
  });
}
function parseMoneyBR(value) {
  if (typeof value === "number") return value;
  let v = String(value || "").trim().replace(/[R$\s]/g, "");
  if (v.includes(",")) v = v.replace(/\./g, "").replace(",", ".");
  return Number(v) || 0;
}
function getManagerBalance() {
  const saved = Number(localStorage.getItem("ticketnow_manager_balance"));
  if (Number.isFinite(saved) && saved >= 0) return saved;
  const old = Number(sessionStorage.getItem("ticketnow_manager_balance"));
  if (Number.isFinite(old) && old >= 0) {
    localStorage.setItem("ticketnow_manager_balance", String(old));
    return old;
  }
  localStorage.setItem("ticketnow_manager_balance", "14290");
  return 14290;
}
function setManagerBalance(v) { localStorage.setItem("ticketnow_manager_balance", String(Math.max(0, Number(v) || 0))) }
function validPassword(value) { return /[A-Z]/.test(value) && /[^A-Za-z0-9]/.test(value) && value.length >= 6 }
function onlyDigits(value, max) {
  const clean = String(value || "").replace(/\D/g, "");
  return typeof max === "number" ? clean.slice(0, max) : clean;
}
// Páginas do gerente sao protegidas no servidor; nao ha senha no codigo do cliente.
function formatAccount(account) {
  if (!account) return "Conta bancária informada";
  const bank = account.bank || "Banco", agency = account.agency || "", number = account.number || "";
  return bank + (agency ? " · Ag. " + agency : "") + (number ? " · Conta " + number : "");
}


function getPurchases() {
  if(document.querySelector('.manager-page') || document.getElementById('withdrawForm') || document.querySelector('.withdraw-success')) return adminPurchases;
  try { return JSON.parse(localStorage.getItem("ticketnow_purchases") || "[]"); } catch(e) { return []; }
}
function purchaseDate(item) { return new Date(item.compradoEm || item.dataCompra || Date.now()); }
function inDateRange(d, start, end) { const x=purchaseDate(d); return (!start || x>=start) && (!end || x<=end); }
function getFinanceRange() {
  const period=document.getElementById('financePeriod')?.value||'all';
  const dates=periodDateRange(period);
  const startEl=document.getElementById('financeStart')?.value||'';
  const endEl=document.getElementById('financeEnd')?.value||'';
  return {start:startEl?new Date(startEl+'T00:00:00'):dates.start,end:endEl?new Date(endEl+'T23:59:59.999'):dates.end};
}
function periodDateRange(period){
  const now=new Date();now.setHours(23,59,59,999);
  let start=null,end=now;
  if(period==='month')start=new Date(now.getFullYear(),now.getMonth(),1);
  else if(period==='previous') {start=new Date(now.getFullYear(),now.getMonth()-1,1);end=new Date(now.getFullYear(),now.getMonth(),0,23,59,59,999);}
  else if(period==='30'||period==='7') {start=new Date(now.getFullYear(),now.getMonth(),now.getDate()-Number(period)+1);}
  else end=null;
  return {start,end};
}
function financeData(start,end,category='all') {
  const all=getPurchases().filter(x=>inDateRange(x,start,end)&&(category==='all'||eventCategoryForOrder(x)===category));
  const confirmed=all.filter(salePaid);
  const tickets=confirmed.reduce((n,x)=>n+Number(x.qtd||1),0);
  const revenue=confirmed.reduce((n,x)=>n+saleAmount(x),0);
  const fees=revenue*0.07, profit=revenue*0.12, payable=revenue*0.85;
  const clients=new Set(confirmed.map(x=>x.cliente?.email||x.ownerEmail||x.pedido)).size;
  const cancelled=all.filter(x=>saleStatus(x)==='CANCELADO');
  const cancelledAmount=cancelled.reduce((n,x)=>n+saleAmount(x),0);
  const counts={confirmed:confirmed.length,cancelled:cancelled.length,cancelledAmount,
    pending:all.filter(x=>saleStatus(x)==='PENDENTE').length,refunded:all.filter(x=>saleStatus(x)==='ESTORNADO').length};
  return {all,confirmed,tickets,revenue,fees,profit,payable,clients,counts};
}
function totalAutomaticBalance() {
  const sales=getPurchases().filter(salePaid).reduce((n,x)=>n+saleAmount(x),0);
  const alreadyWithdrawn=Number(localStorage.getItem('ticketnow_withdrawn_total')||0);
  return Math.max(0,sales*0.85-alreadyWithdrawn);
}
function renderFinanceDashboard() {
  if(!document.getElementById('financeRevenue'))return;
  const {start,end}=getFinanceRange();
  const set=(id,val)=>{const e=document.getElementById(id);if(e)e.textContent=val;};
  if(start&&end&&start>end){
    const label=document.getElementById('financePeriodLabel');if(label)label.textContent='A data inicial deve ser anterior à final.';
    return;
  }
  const d=financeData(start,end,document.getElementById('financeCategory')?.value||'all');
  set('financeTickets',d.tickets.toLocaleString('pt-BR'));set('financeRevenue',money(d.revenue));
  set('financeFees',money(d.fees));set('financeProfit',money(d.profit));
  set('financePayable',money(d.payable));set('financeClients',d.clients.toLocaleString('pt-BR'));
  set('financePaid',d.counts.confirmed.toLocaleString('pt-BR'));set('financeCancelled',d.counts.cancelled.toLocaleString('pt-BR'));set('financeCancelledAmount',money(d.counts.cancelledAmount));
  set('financePending',d.counts.pending.toLocaleString('pt-BR'));set('financeRefunded',d.counts.refunded.toLocaleString('pt-BR'));
  const balance=totalAutomaticBalance();set('saldoGerente',money(balance));set('saldoLateral',money(balance));
  const label=document.getElementById('financePeriodLabel');if(label)label.textContent=start||end?((start?start.toLocaleDateString('pt-BR'):'início')+' até '+(end?end.toLocaleDateString('pt-BR'):'hoje')):'Todo o período';
  const recent=document.getElementById('financeRecent');if(recent){const rows=d.all.slice().sort((a,b)=>purchaseDate(b)-purchaseDate(a)).slice(0,5);
    recent.innerHTML='<div class="sales-head"><span>ID</span><span>EVENTO</span><span>CLIENTE</span><span>DATA</span><span>VALOR</span><span>STATUS</span></div>'+(rows.length?rows.map(x=>saleRow(x)).join(''):'<div class="empty-state">Nenhuma venda encontrada neste período.</div>');}
  const ev=document.getElementById('financeEvents');if(ev){const map={};d.confirmed.forEach(x=>{const n=eventNameForOrder(x);map[n]=(map[n]||0)+saleAmount(x);});
    ev.innerHTML=Object.entries(map).sort((a,b)=>b[1]-a[1]).slice(0,20).map(([n,v])=>`<div class="event-sale-row"><div><b>${ticketHtmlEscape(n)}</b><span>Vendas confirmadas</span></div><strong>${money(v)}</strong></div>`).join('')||'<div class="empty-state">Sem vendas confirmadas no período.</div>';}
  const chart=document.getElementById('financeChart');if(chart){
    const earliest=d.all.map(x=>purchaseDate(x).getTime()).filter(Number.isFinite);
    const baseStart=start||new Date(Math.min(...earliest,Date.now()));
    const baseEnd=end||new Date();
    const span=Math.max(1,Math.min(730,Math.ceil((baseEnd-baseStart)/86400000)+1));
    const bucketCount=Math.min(span,14),step=Math.max(1,Math.ceil(span/bucketCount)),buckets=[];
    for(let i=0;i<span;i+=step){
      const day=new Date(baseStart);day.setDate(day.getDate()+i);day.setHours(0,0,0,0);
      const endDay=new Date(day);endDay.setDate(endDay.getDate()+step-1);endDay.setHours(23,59,59,999);
      const total=d.confirmed.filter(x=>purchaseDate(x)>=day&&purchaseDate(x)<=endDay).reduce((n,x)=>n+saleAmount(x),0);
      buckets.push({day,total});
    }
    const max=Math.max(...buckets.map(x=>x.total),1);
    chart.innerHTML=buckets.map(x=>`<div class="finance-bar"><span>${money(x.total)}</span><i style="height:${Math.max(4,Math.min(100,x.total/max*100))}%"></i><small>${x.day.toLocaleDateString('pt-BR',{day:'2-digit',month:'2-digit'})}</small></div>`).join('');
  }
}
function renderReports(){
  if(!document.getElementById('reportRevenue'))return;
  const {start:periodStart,end:periodEnd}=periodDateRange(document.getElementById('reportPeriod')?.value||'all');
  const first=document.getElementById('reportStart')?.value||'';
  const last=document.getElementById('reportEnd')?.value||'';
  const start=first?new Date(first+'T00:00:00'):periodStart;
  const end=last?new Date(last+'T23:59:59.999'):periodEnd;
  const count=document.getElementById('reportCounts');
  if(start&&end&&start>end){if(count)count.textContent='A data inicial não pode ser posterior à data final.';return;}
  const d=financeData(start,end,document.getElementById('reportCategory')?.value||'all');
  document.getElementById('reportRevenue').textContent=money(d.revenue);
  document.getElementById('reportProfit').textContent=money(d.profit);
  document.getElementById('reportFees').textContent=money(d.fees);
  document.getElementById('reportBalance').textContent=money(totalAutomaticBalance());
  if(count)count.textContent=`${d.counts.confirmed} vendas pagas · ${d.counts.cancelled} canceladas · ${d.counts.pending} pendentes · ${d.counts.refunded} estornadas no filtro`;
}
function renderSalesPage(){
  const box=document.getElementById('salesDetails');if(!box)return;
  const inputs=['salesPeriod','salesSearch','salesStatus','salesCategory','salesStart','salesEnd'];
  const draw=()=>{
    const {start:byPeriodStart,end:byPeriodEnd}=periodDateRange(document.getElementById('salesPeriod')?.value||'all');
    const first=document.getElementById('salesStart')?.value||'',last=document.getElementById('salesEnd')?.value||'';
    const start=first?new Date(first+'T00:00:00'):byPeriodStart;
    const end=last?new Date(last+'T23:59:59.999'):byPeriodEnd;
    const status=document.getElementById('salesStatus')?.value||'all';
    const category=document.getElementById('salesCategory')?.value||'all';
    const search=(document.getElementById('salesSearch')?.value||'').trim().toLocaleLowerCase('pt-BR');
    const data=financeData(null,null).all.filter(x=>inDateRange(x,start,end)&&
      (status==='all'||saleStatus(x)===status)&&
      (category==='all'||eventCategoryForOrder(x)===category)&&
      (!search||[x.pedido,eventNameForOrder(x),eventCategoryForOrder(x),x.cliente?.nome,x.cliente?.email,x.cliente?.cpf].join(' ').toLocaleLowerCase('pt-BR').includes(search)));
    const summary=document.getElementById('salesResultCount');
    if(summary)summary.textContent=`${data.length} venda(s) encontradas · ${data.filter(salePaid).length} pagas · ${data.filter(x=>saleStatus(x)==='CANCELADO').length} canceladas`;
    box.innerHTML='<div class="sales-head"><span>PEDIDO</span><span>EVENTO</span><span>CLIENTE</span><span>DATA</span><span>VALOR</span><span>STATUS</span></div>'+
      (start&&end&&start>end?'<div class="empty-state">A data inicial não pode ser posterior à final.</div>':
        data.length?data.sort((a,b)=>purchaseDate(b)-purchaseDate(a)).map(x=>saleRow(x,true)).join(''):'<div class="empty-state">Nenhuma venda encontrada para os filtros informados.</div>');
  };
  for(const id of inputs){const field=document.getElementById(id);if(field){field.addEventListener('change',draw);field.addEventListener('input',draw);}}
  document.getElementById('clearSalesFilters')?.addEventListener('click',()=>{for(const id of inputs){const field=document.getElementById(id);if(field)field.value=id==='salesPeriod'||id==='salesStatus'||id==='salesCategory'?'all':'';}draw();});
  draw();
}
function renderClients(){
  const box=document.getElementById('clientList');if(!box)return;
  const draw=()=>{
    const map=new Map();
    for(const u of adminClients){map.set(u.email.toLowerCase(),{nome:u.name,email:u.email,cpf:u.cpf,compras:0,total:0,canceladas:0,pendentes:0,demo:u.demo});}
    for(const x of getPurchases()){
      const c=x.cliente||{};const key=String(c.email||x.ownerEmail||x.pedido||'').toLowerCase();
      if(!map.has(key))map.set(key,{nome:c.nome||'Cliente',email:c.email||key,cpf:c.cpf||'',compras:0,total:0,canceladas:0,pendentes:0});
      const entry=map.get(key);
      if(salePaid(x)){entry.compras+=Number(x.qtd||1);entry.total+=saleAmount(x);}
      else if(saleStatus(x)==='CANCELADO'||saleStatus(x)==='ESTORNADO')entry.canceladas++;
      else if(saleStatus(x)==='PENDENTE')entry.pendentes++;
    }
    const search=(document.getElementById('clientSearch')?.value||'').toLocaleLowerCase('pt-BR').trim();
    const type=document.getElementById('clientType')?.value||'all';
    const arr=[...map.values()].filter(c=>(!search||[c.nome,c.email,c.cpf].join(' ').toLocaleLowerCase('pt-BR').includes(search))&&
      (type==='all'||(type==='buyers'&&c.compras>0)||(type==='noorders'&&c.compras===0)));
    const summary=document.getElementById('clientsResultCount');if(summary)summary.textContent=`${arr.length} cliente(s) encontrado(s)`;
    box.innerHTML=arr.length?arr.sort((a,b)=>b.total-a.total||a.nome.localeCompare(b.nome,'pt-BR')).map(c=>
      `<div class="client-card"><div><strong>${ticketHtmlEscape(c.nome||'Cliente')}</strong><span>${ticketHtmlEscape(c.email||'E-mail não informado')}</span><small>CPF: ${ticketHtmlEscape(c.cpf||'-')} · ${c.compras} ingresso(s) pago(s) · ${c.canceladas} cancelado(s)${c.pendentes?' · '+c.pendentes+' pendente(s)':''}</small></div><b>${money(c.total)}</b></div>`).join(''):
      '<div class="empty-state">Nenhum cliente encontrado.</div>';
  };
  document.getElementById('clientSearch')?.addEventListener('input',draw);
  document.getElementById('clientType')?.addEventListener('change',draw);
  draw();
}
function applyTheme(){const theme=localStorage.getItem("ticketnow_theme")||"dark";document.documentElement.setAttribute("data-theme",theme);document.querySelectorAll(".theme-toggle").forEach(b=>{b.textContent=theme==="light"?"☾ MODO ESCURO":"☀ MODO CLARO";b.title=theme==="light"?"Ativar modo escuro":"Ativar modo claro"})}
function setupTheme(){
  const nav=document.querySelector(".nav");
  const fallback=document.querySelector(".header-icons");
  const box=nav||fallback;
  if(box && !box.querySelector(".theme-toggle")){
    const b=document.createElement("button");
    b.className="theme-toggle";
    b.type="button";
    b.addEventListener("click",()=>{
      localStorage.setItem("ticketnow_theme",(localStorage.getItem("ticketnow_theme")||"dark")==="dark"?"light":"dark");
      applyTheme();
    });
    box.appendChild(b);
  }
  applyTheme();
}
// Os dados financeiros nao sao expostos na navegacao publica.
let adminPurchases=[];
async function loadAdminPurchases(){
  const response=await fetch('/api/admin/purchases',{
    method:'POST',headers:{'Content-Type':'application/json'},
    credentials:'same-origin',body:'{}',cache:'no-store'
  });
  if(response.status===401){location.replace('admin-login.php');return false;}
  if(!response.ok)throw new Error('Nao foi possivel carregar os dados do financeiro.');
  const data=await response.json();
  adminPurchases=Array.isArray(data.purchases)?data.purchases:[];
  adminEventIndex=Object.fromEntries((data.events||[]).map(e=>[e.id,e]));
  if(document.getElementById('clientList')){
    const clientsResponse=await fetch('/api/admin/clients',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:'{}',cache:'no-store'});
    if(!clientsResponse.ok)throw new Error('Não foi possível carregar os clientes cadastrados.');
    adminClients=(await clientsResponse.json()).clients||[];
  }
  return true;
}

document.addEventListener("DOMContentLoaded", async () => {
  // A sessao da conta dura ate fechar esta aba ou clicar em "Sair da conta".
  // Nunca apagar sessionStorage ao mudar de pagina ou atualizar (F5).
  setupTheme();
  setupNavigationCategories();
  await loadPublishedEvents();
  renderPublishedEvents();
  setupHomeFilters();
  setupTicketFields();
  setupCreateEvent();
  if(document.querySelector('.manager-page') || document.getElementById('withdrawForm') || document.querySelector('.withdraw-success')) {
    try { if(!await loadAdminPurchases())return; }
    catch(e){alert(e.message);return;}
  }

  // Reconhece automaticamente o evento aberto.
  // Nas paginas detalhesevento1/2/3/4 o ID vem de window.DETALHE_EVENTO_ID.
  // Em links com ?evento=3, o ID vem da URL.
  const currentEventId = getSelectedEventId();
  if (window.DETALHE_EVENTO_ID || qs("evento")) saveSelectedEvent(currentEventId);

  // Links antigos e seleções salvas não reabrem eventos indisponíveis.
  const requestedId=qs('evento')||window.DETALHE_EVENTO_ID;
  if(requestedId && !isEventAvailable(requestedId) &&
      (document.getElementById('eventName')||document.getElementById('sectorList'))){
    location.replace('index.php?evento=indisponivel');return;
  }
  if(document.getElementById('sectorList') && !isEventAvailable(currentEventId)){
    location.replace('index.php?evento=indisponivel');return;
  }
  if(sessionStorage.getItem('ticketnow_removed_unavailable_events')==='1' &&
      (document.getElementById('cartItems')||document.getElementById('paymentTotal'))){
    sessionStorage.removeItem('ticketnow_removed_unavailable_events');
    showToast('Um evento inativo ou excluído foi removido da sua sacola.');
  }
  // O botao VER INGRESSOS sempre leva o evento correto para a pagina unica de setores.
  const detailSectorButton = document.getElementById("goSector");
  if (detailSectorButton && (window.DETALHE_EVENTO_ID || qs("evento"))) {
    detailSectorButton.href = "setores.php?evento=" + currentEventId;
  }
  updateBagCount();
  updateProfileLink();
  renderClientAccount();

  const adminLogout = document.getElementById("adminLogout");
  if (adminLogout) adminLogout.addEventListener("click", async e => {
    e.preventDefault();
    try{await fetch('/api/admin/logout',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:'{}'});}
    finally{location.replace('login.php');}
  });

  const adminLogin = document.getElementById("adminLoginForm");
  if (adminLogin) {
    adminLogin.addEventListener("submit", async e => {
      e.preventDefault();
      const submit=adminLogin.querySelector('button[type="submit"]');
      const user = document.getElementById("adminUser").value.trim();
      const pass = document.getElementById("adminPass").value;
      const error = document.getElementById("adminLoginError");
      error.style.display='none';
      submit.disabled=true;
      try{
        const res=await fetch('/api/admin/login',{
          method:'POST',headers:{'Content-Type':'application/json'},
          credentials:'same-origin',body:JSON.stringify({username:user,password:pass}),cache:'no-store'
        });
        const data=await res.json();
        if(!res.ok)throw new Error(data.error||'Nao foi possivel acessar o financeiro.');
        go('financeiro.php');
      }catch(err){
        error.textContent=err.message;
        error.style.display='block';
      }finally{submit.disabled=false;}
    });
  }

  // Autenticacao de clientes no servidor (senha nunca fica no sessionStorage).
  const api = ticketnowApi;
  const showAuthError = (form, id, message) => {
    let el = document.getElementById(id);
    if (!el) {el=document.createElement('div');el.id=id;el.className='auth-error';form.insertBefore(el,form.querySelector('.btn'));}
    el.textContent=message;el.style.display='block';
  };
  const login = document.getElementById('loginForm');
  if (login) login.addEventListener('submit', async e => {
    e.preventDefault();
    const btn=login.querySelector('button[type=submit]');btn.disabled=true;
    try {
      const result=await api('login',{user:(/^[\d.\-]+$/.test(document.getElementById('loginUser').value.trim())?onlyDigits(document.getElementById('loginUser').value,11):document.getElementById('loginUser').value.trim()),password:document.getElementById('loginPass').value});
      sessionStorage.setItem('ticketnow_user_name',result.name);
      sessionStorage.setItem('ticketnow_user_email',result.email);
      sessionStorage.setItem('ticketnow_user_cpf',result.cpf);
      sessionStorage.setItem('ticketnow_auth_token',result.token);
      sessionStorage.setItem('ticketnow_logged_in','1');
      sessionStorage.removeItem('ticketnow_password');
      const destination=sessionStorage.getItem('ticketnow_after_login') || 'painelcliente.php';
      sessionStorage.removeItem('ticketnow_after_login');
      go(destination);
    } catch(err) {showAuthError(login,'loginError',err.message);} finally {btn.disabled=false;}
  });
  const cadastro=document.getElementById('cadastroForm');
  if (cadastro) cadastro.addEventListener('submit',async e=>{
    e.preventDefault();
    const inputs=cadastro.querySelectorAll('input');
    const name=inputs[0].value.trim(),email=inputs[1].value.trim(),cpf=onlyDigits(inputs[2].value,11),password=inputs[3].value;
    if(!/^\d{11}$/.test(cpf)){showAuthError(cadastro,'cadastroPasswordError','O CPF deve ter exatamente 11 números.');return;}
    if(!validPassword(password)){showAuthError(cadastro,'cadastroPasswordError','Senha: mínimo 6 caracteres, 1 maiúscula e 1 caractere especial.');return;}
    const btn=cadastro.querySelector('button[type=submit]');btn.disabled=true;
    try {await api('register',{name,email,cpf,password});
      sessionStorage.setItem('ticketnow_user_name',name);
      sessionStorage.setItem('ticketnow_user_email',email);
      sessionStorage.setItem('ticketnow_user_cpf',cpf);
      sessionStorage.removeItem('ticketnow_password');
      go('login.php');
    }catch(err){showAuthError(cadastro,'cadastroPasswordError',err.message);}finally{btn.disabled=false;}
  });
  const recoveryForm=document.getElementById('recoveryForm');
  if(recoveryForm){
    let recoveryEmail='',resetToken='';
    const msg=document.getElementById('recoveryMessage');
    const notify=(message)=>{msg.textContent=message;msg.style.display='block';};
    document.getElementById('sendRecoveryCode').addEventListener('click',async()=>{
      const field=document.getElementById('recoveryUser');
      if(!field.reportValidity())return;
      const btn=document.getElementById('sendRecoveryCode');btn.disabled=true;
      try{
        recoveryEmail=field.value.trim().toLowerCase();
        await api('recovery/request',{email:recoveryEmail});
        document.getElementById('recoveryStep1').style.display='none';
        document.getElementById('recoveryStep2').style.display='block';
        notify('Se este e-mail estiver cadastrado, você receberá um código de 6 dígitos. Confira também o spam.');
      }catch(err){notify(err.message);}finally{btn.disabled=false;}
    });
    document.getElementById('verifyRecoveryCode').addEventListener('click',async()=>{
      const code=document.getElementById('recoveryCode').value.trim();
      const btn=document.getElementById('verifyRecoveryCode');btn.disabled=true;
      try{
        const result=await api('recovery/verify',{email:recoveryEmail,code});
        resetToken=result.resetToken;
        document.getElementById('recoveryStep2').style.display='none';
        document.getElementById('recoveryStep3').style.display='block';
        msg.style.display='none';
      }catch(err){notify(err.message);}finally{btn.disabled=false;}
    });
    recoveryForm.addEventListener('submit',async e=>{
      e.preventDefault();
      const pass=document.getElementById('newPassword').value,confirm=document.getElementById('confirmPassword').value;
      const error=document.getElementById('passwordMatchError');
      if(!validPassword(pass)){error.textContent='Senha: mínimo 6 caracteres, 1 maiúscula e 1 caractere especial.';error.style.display='block';return;}
      if(pass!==confirm){error.textContent='As senhas não coincidem.';error.style.display='block';return;}
      const btn=recoveryForm.querySelector('button[type=submit]');btn.disabled=true;
      try{
        await api('recovery/reset',{email:recoveryEmail,resetToken,newPassword:pass});
        resetToken='';sessionStorage.removeItem('ticketnow_password');
        document.getElementById('recoveryStep3').style.display='none';
        error.style.display='none';notify('Senha alterada! Agora entre com sua nova senha.');
        setTimeout(()=>go('login.php'),1800);
      }catch(err){notify(err.message);}finally{btn.disabled=false;}
    });
  }

  const ticketsArea = document.getElementById("ticketsArea");
  if (ticketsArea) {
    if (!isLoggedIn()) {
      ticketsArea.innerHTML='<div class="no-tickets"><h1>ENTRE NA SUA CONTA</h1><p>Faça login para consultar seus ingressos.</p><a class="btn" href="login.php">ENTRAR</a></div>';
    } else {
      ticketsArea.innerHTML='<div class="no-tickets"><p>Carregando seus ingressos...</p></div>';
      getOwnedTickets().then(purchases => {
        if (!purchases.length) {
          ticketsArea.innerHTML=`<div class="no-tickets"><div class="no-tickets-icon">🎟</div><h1>NÃO HÁ INGRESSOS COMPRADOS</h1><p>Você ainda não possui ingressos na sua conta.</p><span>Encontre seu próximo evento e garanta seu ingresso.</span><a class="btn" href="index.php">VER EVENTOS</a></div>`;
          return;
        }
        ticketsArea.innerHTML=`<div class="tickets-header"><div><h1>MEUS INGRESSOS</h1><p>Consulte seus ingressos digitais e acompanhe seus pedidos.</p></div><a class="btn" href="index.php">COMPRAR MAIS</a></div>
        <div class="tickets-list">${purchases.map(it=>{
          const ev=it.eventoResumo||EVENTS[it.evento]||{nome:'Evento',data:'',local:''};
          const used=!!it.usedAt, cancelled=String(it.status||'CONFIRMADO').toUpperCase()==='CANCELADO';
          const ticketLink='ingresso.php?ticket='+encodeURIComponent(it.ticketId);
          const eventDate=ev.dataEvento||'';
          const daysLeft=daysUntilEvent(eventDate);
          const canCancel=!cancelled&&!used&&daysLeft>=3&&String(it.ticketId||'').endsWith(':1');
          return `<article class="owned-ticket ${cancelled?'owned-ticket-cancelled':''}"><div class="owned-ticket-main"><span class="owned-ticket-label">PEDIDO ${cancelled?'CANCELADO':'CONFIRMADO'}</span><h2>${ticketHtmlEscape(ev.nome||it.eventoNome||'Evento')}</h2><p>${ticketHtmlEscape(ev.data||'')} · ${ticketHtmlEscape(ev.local||'')}</p><p>Setor: <b>${ticketHtmlEscape(it.setor)}</b> · ${cancelled?Number(it.qtd||1)+' ingresso(s)':'1 ingresso'} · Pedido <b>${ticketHtmlEscape(it.pedido)}</b></p>${cancelled?'<span class="sales-status status-cancelado">COMPRA CANCELADA</span>':`<span class="ticket-status ${used?'ticket-used':''}">${used?'UTILIZADO':'DISPONÍVEL'}</span><a class="owned-ticket-action" href="${ticketLink}">ABRIR MEU INGRESSO</a>${canCancel?`<button class="ticket-cancel-button" type="button" data-cancel-pedido="${ticketHtmlEscape(it.pedido)}">CANCELAR COMPRA</button>`:!used?'<small class="ticket-cancel-note">Cancelamento disponível até 3 dias antes do evento.</small>':''}`}</div>${cancelled?'':'<div class="owned-ticket-qr">QR</div>'}</article>`;
        }).join("")}</div>`;
        // Modal profissional de confirmação e retorno do cancelamento
        let cancelModal=document.getElementById('ticketCancelModal');
        if(!cancelModal){
          cancelModal=document.createElement('div');
          cancelModal.id='ticketCancelModal';
          cancelModal.className='ticket-cancel-modal';
          cancelModal.setAttribute('aria-hidden','true');
          cancelModal.innerHTML=`<div class="ticket-cancel-backdrop" data-cancel-close></div>
            <section class="ticket-cancel-dialog" role="dialog" aria-modal="true" aria-labelledby="ticketCancelTitle">
              <button class="ticket-cancel-close" type="button" aria-label="Fechar" data-cancel-close>×</button>
              <div class="ticket-cancel-symbol" id="ticketCancelSymbol">!</div>
              <h2 id="ticketCancelTitle">Confirmar cancelamento?</h2>
              <p id="ticketCancelMessage">Tem certeza de que deseja cancelar esta compra? Os ingressos vinculados ao pedido serão cancelados e não poderão ser utilizados.</p>
              <div class="ticket-cancel-actions">
                <button type="button" class="ticket-cancel-keep" data-cancel-close>Manter compra</button>
                <button type="button" class="ticket-cancel-confirm" id="ticketCancelConfirm">Sim, cancelar compra</button>
              </div>
            </section>`;
          document.body.appendChild(cancelModal);
        }
        let selectedCancelButton=null;
        const closeCancelModal=()=>{
          cancelModal.classList.remove('is-visible');
          cancelModal.setAttribute('aria-hidden','true');
          selectedCancelButton=null;
        };
        const showCancelResult=(success,message)=>{
          cancelModal.querySelector('#ticketCancelSymbol').textContent=success?'✓':'!';
          cancelModal.querySelector('#ticketCancelSymbol').className='ticket-cancel-symbol '+(success?'is-success':'is-error');
          cancelModal.querySelector('#ticketCancelTitle').textContent=success?'Compra cancelada com sucesso!':'Não foi possível cancelar';
          cancelModal.querySelector('#ticketCancelMessage').textContent=message;
          cancelModal.querySelector('.ticket-cancel-actions').innerHTML=success
            ?'<button type="button" class="ticket-cancel-confirm" id="ticketCancelDone">Entendi</button>'
            :'<button type="button" class="ticket-cancel-keep" data-cancel-close>Fechar</button>';
          if(success)cancelModal.querySelector('#ticketCancelDone').addEventListener('click',()=>location.reload());
          cancelModal.classList.add('is-visible');
          cancelModal.setAttribute('aria-hidden','false');
        };
        ticketsArea.querySelectorAll('[data-cancel-pedido]').forEach(button=>button.addEventListener('click',()=>{
          selectedCancelButton=button;
          cancelModal.querySelector('#ticketCancelSymbol').textContent='!';
          cancelModal.querySelector('#ticketCancelSymbol').className='ticket-cancel-symbol';
          cancelModal.querySelector('#ticketCancelTitle').textContent='Confirmar cancelamento?';
          cancelModal.querySelector('#ticketCancelMessage').textContent='Tem certeza de que deseja cancelar esta compra? Todos os ingressos vinculados a este pedido serão cancelados. Esta ação não poderá ser desfeita.';
          cancelModal.querySelector('.ticket-cancel-actions').innerHTML='<button type="button" class="ticket-cancel-keep" data-cancel-close>Não, manter compra</button><button type="button" class="ticket-cancel-confirm" id="ticketCancelConfirm">Sim, cancelar compra</button>';
          cancelModal.classList.add('is-visible');
          cancelModal.setAttribute('aria-hidden','false');
          cancelModal.querySelector('#ticketCancelConfirm').addEventListener('click',async()=>{
            const confirmButton=cancelModal.querySelector('#ticketCancelConfirm');
            confirmButton.disabled=true;confirmButton.textContent='CANCELANDO...';
            try{
              await ticketnowApi('tickets/cancel',{pedido:selectedCancelButton.dataset.cancelPedido});
              showCancelResult(true,'Seu pedido foi cancelado. O status dos ingressos e o resumo financeiro foram atualizados.');
            }catch(error){
              showCancelResult(false,error.message||'Tente novamente ou entre em contato com o suporte.');
            }
          });
        }));
        cancelModal.addEventListener('click',event=>{if(event.target.closest('[data-cancel-close]'))closeCancelModal();});
        document.addEventListener('keydown',event=>{if(event.key==='Escape'&&cancelModal.classList.contains('is-visible'))closeCancelModal();});
      }).catch(err=>{
        ticketsArea.innerHTML=`<div class="no-tickets"><h1>NÃO FOI POSSÍVEL CARREGAR</h1><p>${ticketHtmlEscape(err.message)}</p><a class="btn" href="${isLoggedIn()?"meusingresso.php":"login.php"}">${isLoggedIn()?"TENTAR NOVAMENTE":"ENTRAR NOVAMENTE"}</a></div>`;
      });
    }
  }

  const eventName = document.getElementById("eventName");
  if (eventName && (!eventName.dataset.static || Number(qs("evento")) >= 5)) {
    const id = getSelectedEventId(), ev = EVENTS[id] || EVENTS[1]; saveSelectedEvent(id);
    eventName.textContent = ev.nome;
    document.getElementById("eventDate").textContent = ev.data;
    document.getElementById("eventLocal").textContent = ev.local;
    document.getElementById("eventPrice").textContent = money(ev.preco);
    document.getElementById("eventClass").textContent = ev.classificacao;
    document.getElementById("eventDuration").textContent = ev.duracao;
    document.getElementById("eventOpening").textContent = ev.abertura;
    const img = document.getElementById("eventImage"); if (img) img.src = ev.img;
    const mapButton=document.querySelector('.google-map-button');if(mapButton&&ev.maps)mapButton.href=ev.maps;
    if(img)img.alt=ev.nome;
    const desc = document.getElementById("eventDescription"); if (desc) desc.textContent = ev.descricao;
    const highlights = document.getElementById("eventHighlights"); if (highlights) highlights.innerHTML = (ev.destaques||[]).map(x => `<li>${ticketHtmlEscape(x)}</li>`).join("");
    const goSector = document.getElementById("goSector"); if (goSector) goSector.href = "setores.php?evento=" + id;
  }

  const visibleMapsButton=document.querySelector('.google-map-button');
  if(visibleMapsButton && EVENTS[currentEventId]?.maps)visibleMapsButton.href=EVENTS[currentEventId].maps;
  const sectorList = document.getElementById("sectorList");
  if (sectorList) {
    const id = saveSelectedEvent(getSelectedEventId()), ev=EVENTS[id]||EVENTS[1], prices=eventPrices(ev), selected = {};
    const sectorMap=document.getElementById('sectorMap');
    if(sectorMap)sectorMap.src=ev.imagemSetores||'https://i.imgur.com/dUAaRvb.jpeg';
    sectorList.innerHTML = prices.map((x, i) => `<div class="sector-row"><span>${x[0]}<br><b style="color:#f4c400">${money(x[1])}</b></span><div class="quantity-control"><button class="qty minus" data-i="${i}" aria-label="Diminuir">−</button><span id="q${i}">0</span><button class="qty plus" data-i="${i}" aria-label="Aumentar">+</button></div></div>`).join("");
    sectorList.querySelectorAll(".plus").forEach(b => b.onclick = () => { let i = b.dataset.i; selected[i] = (selected[i] || 0) + 1; document.getElementById("q" + i).textContent = selected[i] });
    sectorList.querySelectorAll(".minus").forEach(b => b.onclick = () => { let i = b.dataset.i; selected[i] = Math.max(0, (selected[i] || 0) - 1); document.getElementById("q" + i).textContent = selected[i] });
    document.getElementById("continueCart").onclick = () => { const items = []; prices.forEach((x, i) => { if (selected[i] > 0) items.push({ evento: Number(id), setor: x[0], preco: x[1], qtd: selected[i] }) }); if (!items.length) { alert("Selecione pelo menos um ingresso."); return } addItemsToCart(items); updateBagCount(); document.getElementById("continueCart").classList.add("add-to-cart-source"); flyToBag(); showToast("Ingresso adicionado à sacola!"); setTimeout(() => { window.location.href = "index.php#categorias"; }, 650) };
  }

  const cartItems = document.getElementById("cartItems");
  if (cartItems) {
    let items = getCart();
    const recommendation = document.getElementById("cartRecommendation");
    const renderRecommendation = () => {
      if (!recommendation || !items.length) { if (recommendation) recommendation.innerHTML = ""; return; }
      const presentEvents = [...new Set(items.map(i => Number(i.evento)))];
      const recId = Object.keys(EVENTS).map(Number).find(id => isEventAvailable(id)&&!presentEvents.includes(id));
      if(!recId){recommendation.innerHTML='';return;}
      const ev = EVENTS[recId];
      recommendation.innerHTML = `
        <div class="cart-recommendation">
          <h3>QUE TAL MAIS UM?</h3>
          <div class="cart-recommendation-card">
            <div class="cart-recommendation-img"><img src="${ev.img}" alt="${ev.nome}"></div>
            <div class="cart-recommendation-info">
              <h4>${ev.nome}</h4>
              <p>${ev.data} - ${ev.local}<br>Classificação: ${ev.classificacao} · Duração: ${ev.duracao}<br>Abertura dos portões: ${ev.abertura}</p>
              <div class="cart-recommendation-price">${money(ev.preco)}</div>
            </div>
            <a class="btn" href="${eventDetailLink(recId)}">VER EVENTO</a>
          </div>
        </div>`;
    };
    const render = () => {
      items = getCart();
      if (!items.length) {
        cartItems.innerHTML = '<p style="color:#aaa;font-size:12px">Sua sacola está vazia.</p>';
        if (recommendation) recommendation.innerHTML = "";
        document.getElementById("toPayment").disabled = true;
        document.getElementById("toPayment").style.opacity = .4;
        document.getElementById("sumQty").textContent = "0";
        document.getElementById("sumSub").textContent = money(0);
        const feeEl = document.getElementById("sumFee"); if (feeEl) feeEl.textContent = money(0);
        document.getElementById("sumTotal").textContent = money(0);
        return;
      }
      document.getElementById("toPayment").disabled = false;
      document.getElementById("toPayment").style.opacity = 1;
      cartItems.innerHTML = items.map((it, i) => {
        const ev = EVENTS[it.evento] || EVENTS[1];
        return `<div class="cart-item"><div class="cart-item-img"><!-- IMAGEM: capa do ingresso do item --><img class="image-slot" src="${ev.img}" alt="${ev.nome}"></div><div><h3>${ev.nome} - ${it.setor}</h3><p>Classificação: ${ev.classificacao}<br>Data: ${ev.data}<br>Local: ${ev.local}</p></div><div><div class="cart-price">${money(it.preco * it.qtd)}</div><div class="cart-qty-control"><button class="qty minus" data-i="${i}">−</button><span>${it.qtd}</span><button class="qty plus" data-i="${i}">+</button><button class="qty remove" data-remove="${i}">×</button></div></div></div>`;
      }).join("");
      const total = items.reduce((sum, x) => sum + x.preco * x.qtd, 0);
      const qty = items.reduce((sum, x) => sum + x.qtd, 0);
      const fee = total * 0.07;
      const finalTotal = total + fee;
      document.getElementById("sumQty").textContent = qty;
      document.getElementById("sumSub").textContent = money(total);
      const feeEl = document.getElementById("sumFee"); if (feeEl) feeEl.textContent = money(fee);
      document.getElementById("sumTotal").textContent = money(finalTotal);
      cartItems.querySelectorAll(".plus").forEach(b => b.onclick = () => { items[b.dataset.i].qtd++; setCart(items); render(); updateBagCount() });
      cartItems.querySelectorAll(".minus").forEach(b => b.onclick = () => { items[b.dataset.i].qtd--; if (items[b.dataset.i].qtd <= 0) items.splice(b.dataset.i, 1); setCart(items); render(); updateBagCount() });
      cartItems.querySelectorAll("[data-remove]").forEach(b => b.onclick = () => { items.splice(b.dataset.remove, 1); setCart(items); render(); updateBagCount() });
      document.getElementById("toPayment").onclick = () => { if (!items.length) return; go("pagamento.php") };
      renderRecommendation();
    };
    render();
  }

  const paymentTotal = document.getElementById("paymentTotal");
  if (paymentTotal) {
    const items = getCart();
    const subtotal = items.reduce((sum, x) => sum + x.preco * x.qtd, 0);
    const total = totalWithServiceFee(subtotal);
    paymentTotal.textContent = money(total);

    const paymentItems = document.getElementById("paymentItems");
    if (paymentItems) {
      paymentItems.innerHTML = items.length ? items.map(it => {
        const ev = EVENTS[it.evento] || EVENTS[1];
        return `<div class="payment-item"><span>${ticketHtmlEscape(ev.nome)} - ${ticketHtmlEscape(it.setor)}</span><b>${it.qtd}x</b></div>`;
      }).join("") : '<div class="payment-item"><span>Nenhum ingresso selecionado.</span></div>';
      const oldRows = paymentItems.parentElement.querySelectorAll(".payment-breakdown");
      oldRows.forEach(e => e.remove());
      const breakdown = document.createElement("div");
      breakdown.className = "payment-breakdown";
      breakdown.innerHTML = `<div><span>Subtotal</span><span>${money(subtotal)}</span></div><div><span>Taxa de serviço (7%)</span><span>${money(subtotal * 0.07)}</span></div>`;
      paymentItems.after(breakdown);
    }

    if (items.length && !sessionStorage.getItem("ticketnow_checkout_id")) {
      sessionStorage.setItem("ticketnow_checkout_id", "checkout_" + Date.now() + "_" + Math.random().toString(36).slice(2));
    }

    const form = document.getElementById("clientForm");
    const alertEl = document.getElementById("paymentMethodAlert");
    const continuePayment = document.getElementById("continuePayment");
    const radios = document.querySelectorAll('input[name="paymentMethod"]');

    const selectPayment = (radio) => {
      if (!radio) return;
      radios.forEach(r => r.checked = false);
      radio.checked = true;
      document.querySelectorAll(".payment-choice").forEach(choice => choice.classList.remove("selected"));
      const selected = radio.closest(".payment-choice");
      if (selected) selected.classList.add("selected");
      if (alertEl) { alertEl.textContent = ""; alertEl.style.display = "none"; }
    };

    radios.forEach(radio => {
      radio.addEventListener("change", () => selectPayment(radio));
      const label = radio.closest(".payment-choice");
      if (label) {
        label.addEventListener("click", () => selectPayment(radio));
      }
    });

    if (continuePayment) {
      continuePayment.addEventListener("click", continuarPagamento);
    }

    if(form){
      let prior={};try{prior=JSON.parse(sessionStorage.getItem('ticketnow_client_data')||'{}');}catch{}
      const u=isLoggedIn()?getCurrentUser():{};
      const inputs=form.querySelectorAll('input');
      [prior.nome||u.nome||'',prior.cpf||u.cpf||'',prior.email||u.email||'',prior.telefone||''].forEach((value,i)=>{if(inputs[i]&&value){inputs[i].value=value;inputs[i].dispatchEvent(new Event('input',{bubbles:true}));}});
      form.addEventListener('submit',continuarPagamento);
    }
  }
  const credit=document.getElementById('creditForm');if(credit){
    if(!getCart().length||sessionStorage.getItem('ticketnow_payment_pending')!=='1'||sessionStorage.getItem('ticketnow_payment_method')!=='card'){go('pagamento.php');return;}
    document.getElementById('creditTotal').textContent=money(Number(sessionStorage.getItem('ticketnow_payment_total')||0));
    credit.addEventListener('submit',event=>{
      event.preventDefault();if(!credit.reportValidity())return;
      const number=document.getElementById('cardNumber').value.replace(/\D/g,'');
      const expiry=document.getElementById('cardExpiry').value;
      const month=Number(expiry.slice(0,2)),year=Number('20'+expiry.slice(3));
      const now=new Date();
      const validDate=/^\d{2}\/\d{2}$/.test(expiry)&&month>=1&&month<=12&&new Date(year,month,0)>=new Date(now.getFullYear(),now.getMonth(),1);
      const cvv=document.getElementById('cardCvv').value;
      const error=document.getElementById('cardFormError');
      if(number.length!==16||!validDate||!/^[0-9]{3,4}$/.test(cvv)){
        error.textContent='Confira o número do cartão, a validade (MM/AA) e o código de segurança.';error.style.display='block';return;
      }
      error.style.display='none';
      // Fluxo de pagamento do projeto.
      sessionStorage.setItem('ticketnow_payment_method','card');
      sessionStorage.setItem('ticketnow_payment_complete','1');
      go('comprafinalizada.php');
    });
  }
  const timer = document.getElementById("timer"); if (timer) { if(!getCart().length||sessionStorage.getItem('ticketnow_payment_pending')!=='1'||sessionStorage.getItem('ticketnow_payment_method')!=='pix'){go('pagamento.php');return;} const total = Number(qs("total") || 0); document.getElementById("pixTotal").textContent = money(total); const code = "00020126580014BR.GOV.BCB.PIX0136ticketnow" + Math.random().toString(36).slice(2, 20).toUpperCase(); document.getElementById("pixCode").textContent = code; let seconds = 600; const fill = document.getElementById("timerFill"); let int; const tick = () => { const m = String(Math.floor(seconds / 60)).padStart(2, "0"), s = String(seconds % 60).padStart(2, "0"); timer.textContent = `${m}:${s}`; fill.style.width = (seconds / 600 * 100) + "%"; if (seconds <= 0) { clearInterval(int); document.getElementById("copyPix").disabled = true; document.getElementById("paidPix").disabled = true; return } seconds-- }; tick(); int = setInterval(tick, 1000); document.getElementById("copyPix").onclick = async () => { try { await navigator.clipboard.writeText(code); showToast("Código Pix copiado!") } catch (e) { alert(code) } }; document.getElementById("paidPix").onclick = () => { sessionStorage.setItem("ticketnow_payment_method", "pix"); sessionStorage.setItem("ticketnow_payment_complete","1"); go("comprafinalizada.php") } }
  const purchasePage = document.querySelector(".success");
  if (purchasePage) {
    const link=document.getElementById("viewPurchasedTicket");
    const status=document.getElementById("successOrderText");
    const cart=getCart();
    if(cart.length && sessionStorage.getItem('ticketnow_payment_complete')!=='1'){go('pagamento.php');return;}
    if (cart.length && !isLoggedIn()) {
      sessionStorage.setItem("ticketnow_after_login","comprafinalizada.php");
      go("login.php");
      return;
    }
    if (cart.length && isLoggedIn()) {
      if(link){link.style.pointerEvents="none";link.style.opacity=".45";}
      if(status)status.textContent="Registrando seus ingressos na sua conta...";
      const checkoutId=sessionStorage.getItem("ticketnow_checkout_id") || ("checkout_"+Date.now()+"_"+Math.random().toString(36).slice(2));
      sessionStorage.setItem("ticketnow_checkout_id",checkoutId);
      const clienteForm=(()=>{try{return JSON.parse(sessionStorage.getItem("ticketnow_client_data")||"{}");}catch(e){return {};}})();
      ticketnowApi("tickets/create", {
        checkoutId, items:cart, formaPagamento:sessionStorage.getItem("ticketnow_payment_method")||"pix", telefone:clienteForm.telefone||""
      }).then(response=>{
        // Mantem a listagem financeira local compativel com a versao anterior.
        const old=getPurchases();
        for(const ticket of response.tickets||[]){
          if(!old.some(x=>x.pedido===ticket.pedido))old.push(ticket);
        }
        localStorage.setItem("ticketnow_purchases",JSON.stringify(old));
        sessionStorage.setItem("ticketnow_last_recorded_checkout",checkoutId);
        sessionStorage.removeItem("ticketnow_checkout_id");
        sessionStorage.removeItem('ticketnow_payment_pending');
        sessionStorage.removeItem('ticketnow_payment_complete');
        setCart([]);updateBagCount();
        if(status)status.textContent="Sua compra foi registrada. Seus ingressos estão disponíveis na sua conta.";
        if(link){link.href="meusingresso.php";link.style.pointerEvents="";link.style.opacity="";}
      }).catch(err=>{
        if(status)status.textContent="Não foi possível salvar os ingressos: "+err.message;
        if(link){link.textContent="TENTAR REGISTRAR NOVAMENTE";link.href="#";link.style.pointerEvents="";link.style.opacity="";link.onclick=e=>{e.preventDefault();location.reload();};}
      });
    } else if(status){
      status.textContent="Consulte seus ingressos na sua conta.";
    }
  }

  const withdrawForm = document.getElementById("withdrawForm");
  if (withdrawForm) {
    const balance = totalAutomaticBalance();
    const balanceEl = document.getElementById("withdrawBalance");
    if (balanceEl) balanceEl.textContent = money(balance);
    const amount = document.getElementById("withdrawAmount");
    const error = document.getElementById("withdrawError");
    withdrawForm.addEventListener("submit", e => {
      e.preventDefault();
      const value = parseMoneyBR(amount.value);
      if (!value || value <= 0) { error.textContent = "Digite um valor valido."; error.style.display = "block"; return }
      if (value > balance) { error.textContent = "O valor informado é maior que o saldo disponível."; error.style.display = "block"; return }
      if (!withdrawForm.checkValidity()) { withdrawForm.reportValidity(); return }
      const account = {
        holder: document.getElementById("holderName").value,
        document: document.getElementById("holderDocument").value,
        bank: document.getElementById("bankName").value,
        agency: document.getElementById("bankAgency").value,
        number: document.getElementById("bankAccount").value,
        type: document.getElementById("accountType").value,
        pix: document.getElementById("pixKey").value
      };
      localStorage.setItem("ticketnow_withdrawn_total", String(Number(localStorage.getItem("ticketnow_withdrawn_total")||0)+value));
      sessionStorage.setItem("ticketnow_last_withdraw", JSON.stringify({
        amount: value, account: account, date: new Date().toLocaleString("pt-BR")
      }));
      go("saquesucesso.php");
    });
    amount.addEventListener("input", () => { error.style.display = "none" });
  }
  const successAmount = document.getElementById("successAmount");
  if (successAmount) {
    let last = {}; try { last = JSON.parse(sessionStorage.getItem("ticketnow_last_withdraw") || "{}") } catch (e) { }
    successAmount.textContent = money(last.amount || 0);
    const accountEl = document.getElementById("successAccount");
    if (accountEl) accountEl.textContent = formatAccount(last.account);
  }
  for(const id of ['financePeriod','financeStart','financeEnd','financeCategory']){
    document.getElementById(id)?.addEventListener('change',renderFinanceDashboard);
  }
  document.getElementById('applyFinanceFilter')?.addEventListener('click',renderFinanceDashboard);
  for(const id of ['eventAdminSearch','eventAdminCategory','eventAdminStatus','eventAdminStart','eventAdminEnd']){
    document.getElementById(id)?.addEventListener('input',renderAdminEventList);
    document.getElementById(id)?.addEventListener('change',renderAdminEventList);
  }
  document.getElementById('clearEventAdminFilters')?.addEventListener('click',()=>{
    for(const id of ['eventAdminSearch','eventAdminStart','eventAdminEnd']){const input=document.getElementById(id);if(input)input.value='';}
    for(const id of ['eventAdminCategory','eventAdminStatus']){const input=document.getElementById(id);if(input)input.value='all';}
    renderAdminEventList();
  });
  for(const id of ['reportPeriod','reportStart','reportEnd','reportCategory']){
    document.getElementById(id)?.addEventListener('change',renderReports);
  }
  document.getElementById('applyReportFilter')?.addEventListener('click',renderReports);
  renderFinanceDashboard();
  renderReports();
  renderSalesPage();
  renderClients();


});

// Central de suporte: envio validado ao servidor e protocolo de acompanhamento.
function setupSupportForm() {
  const form=document.getElementById('supportForm');
  if(!form) return;
  const name=document.getElementById('supportName');
  const email=document.getElementById('supportEmail');
  const status=document.getElementById('supportStatus');
  const send=document.getElementById('supportSend');
  if(isLoggedIn()) {
    const profile=currentUser();
    if(profile.nome) name.value=profile.nome;
    if(profile.email) email.value=profile.email;
  }
  form.addEventListener('submit',async event=>{
    event.preventDefault();
    if(!form.reportValidity()) return;
    status.className='support-status';
    status.textContent='Enviando sua solicitação...';
    send.disabled=true;
    send.textContent='ENVIANDO...';
    try {
      const response=await fetch('/api/support',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({
        name:name.value.trim(),email:email.value.trim(),issue:document.getElementById('supportIssue').value,
        description:document.getElementById('supportDescription').value.trim()
      })});
      const data=await response.json();
      if(!response.ok||!data.ok) throw new Error(data.error||'Não foi possível enviar. Tente novamente.');
      status.className='support-status success';
      status.textContent='Solicitação recebida! Protocolo: '+data.protocol+'. Guarde este número.';
      form.reset();
    }catch(error){
      status.className='support-status error';
      status.textContent=error instanceof TypeError?'Não foi possível conectar ao servidor. Abra o TicketNow pelo endereço http://localhost:3000.':(error.message||'Erro ao enviar solicitação.');
    }finally{send.disabled=false;send.textContent='ENVIAR SOLICITAÇÃO';}
  });
}
document.addEventListener('DOMContentLoaded',setupSupportForm);
