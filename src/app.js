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
  return article;
}
function render(){board.replaceChildren();for(const status of Model.statuses){const col=element('section','column '+status);col.id=status;const visible=tasks.filter(t=>t.status===status);const head=element('div','column-head');head.append(element('span','state-icon',icons[status]),element('h3','',labels[status]),element('span','count',String(visible.length)));col.append(head);for(const task of visible)col.append(card(task));if(!visible.length)col.append(element('p','empty','No hay tareas en esta columna.'));board.append(col);}}
render();
