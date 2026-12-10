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
  const controls=element('div','task-controls');const next=element('button','move',task.status==='done'?'↺ Reabrir':'Avanzar →');next.setAttribute('aria-label','Avanzar estado');next.onclick=()=>{task.status=Model.statuses[(Model.statuses.indexOf(task.status)+1)%3];persist('Estado actualizado');};controls.append(next);article.append(controls);
  return article;
}
function render(){board.replaceChildren();for(const status of Model.statuses){const col=element('section','column '+status);col.id=status;const visible=tasks.filter(t=>t.status===status);const head=element('div','column-head');head.append(element('span','state-icon',icons[status]),element('h3','',labels[status]),element('span','count',String(visible.length)));col.append(head);for(const task of visible)col.append(card(task));if(!visible.length)col.append(element('p','empty','No hay tareas en esta columna.'));board.append(col);}}
render();
const actions=document.querySelector('#actions');
const newButton=element('button','primary','+ Nueva tarea');newButton.setAttribute('aria-label','Nueva tarea');actions.append(newButton);
document.querySelector('#modal-root').innerHTML=`<dialog><form id="task-form"><div class="modal-head"><div><div class="eyebrow">CAMPUSFLOW / TAREAS</div><h2 id="dialog-title">Nueva tarea</h2></div><button type="button" class="icon-btn" id="close" aria-label="Cerrar">×</button></div><label for="title">Título</label><input id="title" required maxlength="80" placeholder="Ej. Preparar la entrega"><label for="description">Descripción</label><textarea id="description" maxlength="240" rows="3" placeholder="¿Qué hay que hacer?"></textarea><div class="form-grid"><div><label for="owner">Responsable</label><select id="owner"><option>Víctor</option><option>Diego</option><option>Alberto</option></select></div><div><label for="priority">Prioridad</label><select id="priority"><option value="media">Media</option><option value="alta">Alta</option><option value="baja">Baja</option></select></div></div><label for="due">Fecha límite</label><input id="due" type="date"><div class="modal-actions"><button type="button" id="cancel" class="secondary">Cancelar</button><button type="submit" class="primary">Guardar tarea</button></div></form></dialog><div class="toast" role="status" id="toast"></div>`;
const dialog=document.querySelector('dialog'),form=document.querySelector('#task-form');
const field=id=>document.getElementById(id);
let toastTimer;
function notify(msg){const t=field('toast');t.textContent=msg;t.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>t.classList.remove('show'),2600);}
function persist(message){const ok=Store.save(tasks);render();notify(ok?message:'Cambios en memoria: no se pudo guardar en el navegador.');}
function openTask(){form.reset();dialog.showModal();field('title').focus();}
newButton.addEventListener('click',openTask);field('close').onclick=field('cancel').onclick=()=>dialog.close();
form.addEventListener('submit',e=>{e.preventDefault();const title=field('title').value.trim();if(!title){field('title').setCustomValidity('Escribe un título.');field('title').reportValidity();return;}tasks.push({id:Date.now().toString(36)+Math.random().toString(36).slice(2,5),title,description:field('description').value.trim(),owner:field('owner').value,priority:field('priority').value,status:'todo',due:field('due').value});dialog.close();persist('Tarea creada');});
field('title').addEventListener('input',()=>field('title').setCustomValidity(''));
