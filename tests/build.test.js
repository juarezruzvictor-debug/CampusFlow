const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
test('Demo autónoma contiene los recursos del proyecto sin enlaces externos', () => {
  const html = fs.readFileSync('ABRIR-CAMPUSFLOW.html','utf8');
  for(const file of ['src/styles.css','src/model.js','src/app.js']) assert.ok(html.includes(fs.readFileSync(file,'utf8')));
  assert.doesNotMatch(html,/<script\s+src=|<link\s+rel="stylesheet"/);
});
