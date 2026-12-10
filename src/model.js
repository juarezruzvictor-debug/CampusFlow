// Lógica pura, compartida entre navegador y pruebas.
const Model = (() => {
  const owners=['Víctor','Diego','Alberto'];
  const statuses=['todo','doing','done'];
  const priorities=['alta','media','baja'];
  function seed(){
    const items=[['Diseñar el wireframe','Boceto de las pantallas principales.','Diego','alta','todo',2],['Preparar presentación','Organizar el guion para la exposición.','Alberto','media','todo',5],['Programar el tablero','Montar las columnas y tarjetas.','Víctor','alta','doing',3],['Revisar documentación','Comprobar los requisitos de entrega.','Diego','media','doing',4],['Definir historias de usuario','Identificar los flujos principales.','Alberto','baja','done',0],['Crear repositorio','Preparar la estructura inicial.','Víctor','baja','done',0]];
    return items.map(([title,description,owner,priority,status,days],i)=>{const d=new Date();d.setDate(d.getDate()+days);return {id:String(i+1),title,description,owner,priority,status,due:localDate(d)};});
  }
  function filter(tasks,query,priority){const q=query.trim().toLocaleLowerCase('es');return tasks.filter(t=>(priority==='all'||t.priority===priority)&&[t.title,t.description,t.owner].some(x=>x.toLocaleLowerCase('es').includes(q)));}
  // Compara fechas de calendario local, no horas UTC.
  function localDate(date = new Date()) {
    return [date.getFullYear(), String(date.getMonth()+1).padStart(2,'0'), String(date.getDate()).padStart(2,'0')].join('-');
  }
  function deadline(task, now = new Date()) {
    if (!task.due || task.status === 'done') return 'none';
    const today = localDate(now);
    if (task.due < today) return 'late';
    const limit = new Date(now); limit.setDate(limit.getDate()+3);
    return task.due <= localDate(limit) ? 'soon' : 'later';
  }
  function workload(tasks) {
    return owners.map(owner=>{const assigned=tasks.filter(t=>t.owner===owner);const done=assigned.filter(t=>t.status==='done').length;return {owner,total:assigned.length,done,active:assigned.length-done};});
  }
  return {owners,statuses,priorities,seed,filter,localDate,deadline,workload};
})();
if(typeof module!=='undefined') module.exports=Model;
