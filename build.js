// Genera una copia autónoma para abrir sin servidor ni archivos auxiliares.
const fs = require('node:fs');
const read = file => fs.readFileSync(file, 'utf8');
let html = read('src/plantilla.html');
html = html.replace('<link rel="stylesheet" href="src/styles.css">', () => '<style>\n' + read('src/styles.css') + '\n</style>');
for (const file of ['src/model.js', 'src/app.js']) {
  html = html.replace(`<script src="${file}"></script>`, () => '<script>\n' + read(file) + '\n</script>');
}
html = html.replace('href="index.html"','href="#"');
fs.writeFileSync('index.html', html);
fs.writeFileSync('ABRIR-CAMPUSFLOW.html', html);
console.log('HTML autónomo generado.');

