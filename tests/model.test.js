const test=require('node:test');const assert=require('node:assert/strict');const Model=require('../src/model');
test('Seis tareas y estados válidos',()=>{const a=Model.seed();assert.equal(a.length,6);assert.equal(new Set(a.map(t=>t.id)).size,6);assert.ok(a.every(t=>Model.statuses.includes(t.status)&&Model.owners.includes(t.owner)));});

test('Filtro por búsqueda y prioridad',()=>{assert.equal(Model.filter(Model.seed(),'WIREFRAME','all').length,1);assert.equal(Model.filter(Model.seed(),'','alta').length,2);assert.equal(Model.filter(Model.seed(),'no existe','all').length,0);});
