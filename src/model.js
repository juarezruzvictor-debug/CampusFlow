// Lógica pura, compartida entre navegador y pruebas.
const Model = (() => {
  const owners=['Víctor','Diego','Alberto'];
  const statuses=['todo','doing','done'];
  const priorities=['alta','media','baja'];
  function seed(){
    const items=[['Diseñar el wireframe','Boceto de las pantallas principales.','Diego','alta','todo',2],['Preparar presentación','Organizar el guion para la exposición.','Alberto','media','todo',5],['Programar el tablero','Montar las columnas y tarjetas.','Víctor','alta','doing',3],['Revisar documentación','Comprobar los requisitos de entrega.','Diego','media','doing',4],['Definir historias de usuario','Identificar los flujos principales.','Alberto','baja','done',0],['Crear repositorio','Preparar la estructura inicial.','Víctor','baja','done',0]];
    return items.map(([title,description,owner,priority,status,days],i)=>{const d=new Date();d.setDate(d.getDate()+days);return {id:String(i+1),title,description,owner,priority,status,due:d.toISOString().slice(0,10)};});
  }
  function filter(tasks,query,priority){const q=query.trim().toLocaleLowerCase('es');return tasks.filter(t=>(priority==='all'||t.priority===priority)&&[t.title,t.description,t.owner].some(x=>x.toLocaleLowerCase('es').includes(q)));}
  return {owners,statuses,priorities,seed,filter};
})();
if(typeof module!=='undefined') module.exports=Model;
