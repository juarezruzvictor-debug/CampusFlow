// Persistencia local. Ante datos dañados se recupera la demo.
const Store={key:'campusflow.tasks.v1',load(){try{const raw=localStorage.getItem(this.key);if(raw){const data=JSON.parse(raw);if(Array.isArray(data)&&data.every(t=>t&&typeof t.id==='string'&&typeof t.title==='string'&&typeof t.description==='string'&&Model.owners.includes(t.owner)&&Model.statuses.includes(t.status)&&Model.priorities.includes(t.priority)&&typeof t.due==='string'))return data;}}catch(e){console.warn('No se pudieron leer los datos locales',e);}return Model.seed();},save(tasks){try{localStorage.setItem(this.key,JSON.stringify(tasks));return true;}catch(e){return false;}}};
let tasks=Store.load();
const board=document.querySelector('#board');
const labels={todo:'Pendientes',doing:'En curso',done:'Hechas'};
const icons={todo:'○',doing:'◔',done:'✓'};
function element(tag,cls,text){const node=document.createElement(tag);if(cls)node.className=cls;if(text!==undefined)node.textContent=text;return node;}
function card(task){
  const article=element('article','task');
  const head=element('div','task-top');head.append(element('span','priority '+task.priority,task.priority[0].toUpperCase()+task.priority.slice(1)),element('span','task-id','#'+task.id.slice(-4)));article.append(head,element('h3','',task.title),element('p','description',task.description||'Sin descripción'));
  const foot=element('div','task-foot');const person=element('span','person');person.append(element('span','avatar '+({Víctor:'v',Diego:'d',Alberto:'a'}[task.owner]),task.owner[0]),element('span','',task.owner));foot.append(person,element('span','due',task.due?'◷ '+new Date(task.due+'T12:00:00').toLocaleDateString('es-ES',{day:'numeric',month:'short'}):'Sin fecha'));article.append(foot);
  const urgency=Model.deadline(task);
  if(urgency==='late'||urgency==='soon') article.append(element('div','deadline '+urgency,urgency==='late'?'Fecha vencida':'Entrega próxima · 3 días o menos'));
  const controls=element('div','task-controls');const next=element('button','move',task.status==='done'?'↺ Reabrir':'Avanzar →');next.setAttribute('aria-label','Avanzar estado');next.onclick=()=>{task.status=Model.statuses[(Model.statuses.indexOf(task.status)+1)%3];persist('Estado actualizado');};controls.append(next);const edit=element('button','icon-btn','✎');edit.setAttribute('aria-label','Editar tarea');edit.onclick=()=>openTask(task);const del=element('button','icon-btn danger','×');del.setAttribute('aria-label','Eliminar tarea');del.onclick=()=>{if(confirm('¿Eliminar esta tarea?')){tasks=tasks.filter(t=>t.id!==task.id);persist('Tarea eliminada');}};controls.append(edit,del);article.append(controls);
  return article;
}
function render(){updateMetrics();updateWorkload();board.replaceChildren();let visibleCount=0;for(const status of Model.statuses){const col=element('section','column '+status);col.id=status;const visible=Model.filter(tasks,field("search")?.value||"",field("priority-filter")?.value||"all").filter(t=>t.status===status && (!field("owner-filter")?.value || field("owner-filter").value==="all" || t.owner===field("owner-filter").value) && (!field("deadline-filter")?.value || field("deadline-filter").value==="all" || Model.deadline(t)===field("deadline-filter").value));visibleCount+=visible.length;const head=element('div','column-head');head.append(element('span','state-icon',icons[status]),element('h3','',labels[status]),element('span','count',String(visible.length)));col.append(head);for(const task of visible)col.append(card(task));if(!visible.length)col.append(element('p','empty','No hay tareas en esta columna.'));board.append(col);}field("result-count").textContent=`Mostrando ${visibleCount} de ${tasks.length} tareas`;}

const actions=document.querySelector('#actions');
const newButton=element('button','primary','+ Nueva tarea');newButton.setAttribute('aria-label','Nueva tarea');actions.append(newButton);
const resetButton=element("button","secondary reset-btn","↺ Reiniciar demo");resetButton.setAttribute("aria-label","Reiniciar demo");actions.append(resetButton);resetButton.onclick=()=>{if(confirm("¿Restaurar las seis tareas de ejemplo? Se perderán tus cambios locales.")){tasks=Model.seed();field("search").value="";field("priority-filter").value="all";field("owner-filter").value="all";field("deadline-filter").value="all";persist("Demo restaurada");}};
document.querySelector('#modal-root').innerHTML=`<dialog><form id="task-form"><div class="modal-head"><div><div class="eyebrow">CAMPUSFLOW / TAREAS</div><h2 id="dialog-title">Nueva tarea</h2></div><button type="button" class="icon-btn" id="close" aria-label="Cerrar">×</button></div><label for="title">Título</label><input id="title" required maxlength="80" placeholder="Ej. Preparar la entrega"><label for="description">Descripción</label><textarea id="description" maxlength="240" rows="3" placeholder="¿Qué hay que hacer?"></textarea><div class="form-grid"><div><label for="owner">Responsable</label><select id="owner"><option>Víctor</option><option>Diego</option><option>Alberto</option></select></div><div><label for="priority">Prioridad</label><select id="priority"><option value="media">Media</option><option value="alta">Alta</option><option value="baja">Baja</option></select></div></div><label for="due">Fecha límite</label><input id="due" type="date"><div class="modal-actions"><button type="button" id="cancel" class="secondary">Cancelar</button><button type="submit" class="primary">Guardar tarea</button></div></form></dialog><div class="toast" role="status" id="toast"></div>`;
const dialog=document.querySelector('dialog'),form=document.querySelector('#task-form');dialog.setAttribute('aria-labelledby','dialog-title');
const field=id=>document.getElementById(id);
let toastTimer;
function notify(msg){const t=field('toast');t.textContent=msg;t.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>t.classList.remove('show'),2600);}
function persist(message){const ok=Store.save(tasks);render();notify(ok?message:'Cambios en memoria: no se pudo guardar en el navegador.');}
let editing=null;let previousFocus=null;dialog.addEventListener('close',()=>{if(previousFocus?.isConnected)previousFocus.focus();else newButton.focus();});
function openTask(task=null){previousFocus=document.activeElement;editing=task;form.reset();field('title').setCustomValidity('');field('dialog-title').textContent=task?'Editar tarea':'Nueva tarea';if(task)for(const k of ['title','description','owner','priority','due'])field(k).value=task[k];dialog.showModal();field('title').focus();}
newButton.addEventListener('click',()=>openTask());field('close').onclick=field('cancel').onclick=()=>dialog.close();
form.addEventListener('submit',e=>{e.preventDefault();const title=field('title').value.trim();if(!title){field('title').setCustomValidity('Escribe un título.');field('title').reportValidity();return;}const data={title,description:field('description').value.trim(),owner:field('owner').value,priority:field('priority').value,due:field('due').value};if(editing)Object.assign(editing,data);else tasks.push({...data,id:Date.now().toString(36)+Math.random().toString(36).slice(2,5),status:'todo'});dialog.close();persist(editing?'Tarea editada':'Tarea creada');});
field('title').addEventListener('input',()=>field('title').setCustomValidity(''));

function updateMetrics(){const total=tasks.length,done=tasks.filter(t=>t.status==='done').length,doing=tasks.filter(t=>t.status==='doing').length,pct=total?Math.round(done/total*100):0;field('metrics').innerHTML=`<div class="metrics"><div class="metric"><div class="metric-icon purple">▦</div><div><span>Total de tareas</span><strong id="total">${total}</strong><small>En todo el proyecto</small></div></div><div class="metric"><div class="metric-icon amber">◔</div><div><span>En curso</span><strong>${doing}</strong><small>Trabajo activo</small></div></div><div class="metric"><div class="metric-icon green">✓</div><div><span>Completadas</span><strong id="completed">${done}</strong><small>¡Buen trabajo!</small></div></div><div class="metric progress-metric"><div><span>Progreso total</span><strong>${pct}%</strong><div class="progress-track" role="progressbar" aria-label="Progreso total" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100"><div style="width:${pct}%"></div></div><small>${done} de ${total} tareas</small></div></div></div>`;}
field('filters').innerHTML=`<div class="filter-bar"><div class="search-wrap"><span aria-hidden="true">⌕</span><input id="search" aria-label="Buscar tareas" placeholder="Buscar tareas..."></div><select id="priority-filter" aria-label="Filtrar por prioridad"><option value="all">Todas las prioridades</option><option value="alta">Alta</option><option value="media">Media</option><option value="baja">Baja</option></select><select id="owner-filter" aria-label="Filtrar por responsable"><option value="all">Todo el equipo</option><option>Víctor</option><option>Diego</option><option>Alberto</option></select><select id="deadline-filter" aria-label="Filtrar por vencimiento"><option value="all">Todas las fechas</option><option value="late">Vencidas</option><option value="soon">Próximas (3 días)</option><option value="later">Más adelante</option></select></div>`;
function updateWorkload(){
  const target=field('workload');target.replaceChildren();
  const names={Víctor:'Víctor Juárez',Diego:'Diego Villabaso',Alberto:'Alberto González'};
  for(const person of Model.workload(tasks)){
    const tile=element('article','workload-card');
    const row=element('div','workload-top');row.append(element('span','avatar '+({Víctor:'v',Diego:'d',Alberto:'a'}[person.owner]),person.owner[0]));
    const details=element('div','workload-name');details.append(element('strong','',names[person.owner]),element('small','',`${person.active} pendientes o en curso`));row.append(details,element('strong','workload-number',`${person.done}/${person.total}`));tile.append(row);
    const track=element('div','progress-track');const fill=element('div');fill.setAttribute('style',`width:${person.total?person.done/person.total*100:0}%`);track.append(fill);tile.append(track);target.append(tile);
  }
}
function setView(list){board.className=list?'board list-view':'board';field('view-board').setAttribute('aria-pressed',String(!list));field('view-list').setAttribute('aria-pressed',String(list));}
field('view-board').onclick=()=>setView(false);field('view-list').onclick=()=>setView(true);
field('search').addEventListener('input',render);field('priority-filter').addEventListener('change',render);field('owner-filter').addEventListener('change',render);field('deadline-filter').addEventListener('change',render);render();

// El tema es independiente de las tareas y se recuerda en el navegador.
let dark=false;
try{dark=localStorage.getItem('campusflow.theme')==='dark';}catch(e){}
function setTheme(value){
  dark=value;
  field('app-theme').setAttribute('data-theme',dark?'dark':'light');
  const button=field('theme-toggle');
  button.setAttribute('aria-pressed',String(dark));
  button.setAttribute('aria-label',dark?'Activar modo claro':'Activar modo oscuro');
  button.textContent=dark?'☀ Claro':'☾ Oscuro';
  try{localStorage.setItem('campusflow.theme',dark?'dark':'light');}catch(e){}
}
field('theme-toggle').onclick=()=>setTheme(!dark);
setTheme(dark);

field('clear-filters').onclick=()=>{
  field('search').value='';
  for(const id of ['priority-filter','owner-filter','deadline-filter'])field(id).value='all';
  render();
};
