const test=require('node:test');const assert=require('node:assert/strict');const Model=require('../src/model');
test('Seis tareas y estados válidos',()=>{const a=Model.seed();assert.equal(a.length,6);assert.equal(new Set(a.map(t=>t.id)).size,6);assert.ok(a.every(t=>Model.statuses.includes(t.status)&&Model.owners.includes(t.owner)));});

test('Filtro por búsqueda y prioridad',()=>{assert.equal(Model.filter(Model.seed(),'WIREFRAME','all').length,1);assert.equal(Model.filter(Model.seed(),'','alta').length,2);assert.equal(Model.filter(Model.seed(),'no existe','all').length,0);});

test('vencimientos: pasado, hoy, tres días, futuro y tarea terminada',()=>{
  const m=require('../src/model.js'),now=new Date(2026,11,10,15);
  const t={status:'todo',due:'2026-12-09'};
  assert.equal(m.deadline(t,now),'late');
  assert.equal(m.deadline({...t,due:'2026-12-10'},now),'soon');
  assert.equal(m.deadline({...t,due:'2026-12-13'},now),'soon');
  assert.equal(m.deadline({...t,due:'2026-12-14'},now),'later');
  assert.equal(m.deadline({...t,status:'done'},now),'none');
  assert.equal(m.deadline({...t,due:''},now),'none');
});
