"""Prueba las páginas PHP por CGI, con sesiones reales y una copia aislada de la app."""
import os, re, shutil, sqlite3, subprocess, sys, tempfile
from pathlib import Path
from urllib.parse import urlencode, urlsplit
from http.cookies import SimpleCookie
from contextlib import closing

root = Path(__file__).resolve().parents[1]
cgi = sys.argv[1] if len(sys.argv)>1 else 'php-cgi'
def expect(ok, label):
    if not ok: raise AssertionError(label)
    print(label)

with tempfile.TemporaryDirectory(dir=root.parent) as tmp, closing(sqlite3.connect(Path(tmp)/'demo.sqlite')) as conn:
    app = Path(tmp)
    for folder in ('src','templates','public','config'):
        shutil.copytree(root/folder,app/folder,ignore=shutil.ignore_patterns('database.php') if folder=='config' else None)
    database = app/'demo.sqlite'

    schema = (root/'database/schema.sql').read_text(encoding='utf-8')
    schema = re.sub(r'ENUM\([^)]+\)', 'TEXT',schema.replace('INT AUTO_INCREMENT PRIMARY KEY','INTEGER PRIMARY KEY'))
    seed = re.sub(r'UTC_TIMESTAMP\(\) - INTERVAL (\d+) MINUTE',r"datetime('now','-\1 minutes')",(root/'database/seed.sql').read_text(encoding='utf-8'))
    conn.executescript(schema+seed)
    (app/'config/database.php').write_text("<?php return ['dsn'=>'sqlite:"+database.as_posix()+"','user'=>null,'password'=>null];",encoding='utf-8')
    cookies = SimpleCookie()
    def request(url, data=None):
        uri = urlsplit(url)
        path = (uri.path+'index.php') if uri.path.endswith('/') else uri.path
        body = urlencode(data).encode() if data is not None else b''
        env = dict(os.environ, REDIRECT_STATUS='1', SERVER_PROTOCOL='HTTP/1.1',SERVER_NAME='localhost',SERVER_PORT='8000',
            REQUEST_METHOD='POST' if data is not None else 'GET', SCRIPT_FILENAME=str(app/'public'/path[1:]), SCRIPT_NAME=path,
            QUERY_STRING=uri.query,REQUEST_URI=url,CONTENT_TYPE='application/x-www-form-urlencoded',CONTENT_LENGTH=str(len(body)),
            HTTP_COOKIE='; '.join(k+'='+v.value for k,v in cookies.items()))
        res = subprocess.run([cgi,'-d','cgi.force_redirect=0','-d','session.save_path='+str(app)],input=body,capture_output=True,cwd=app,env=env,check=True)
        headers,html = res.stdout.decode('utf-8').replace('\r\n','\n').split('\n\n',1)
        for value in re.findall('^Set-Cookie: (.*)$',headers,re.M): cookies.load(value)
        if 'Fatal error' in html or '<b>Warning</b>' in html: raise RuntimeError(html)
        return headers,html
    def submit(url, data):
        headers,page = request(url)
        token = re.search(r'name="csrf" value="([^"]+)"',page).group(1)
        return request(url,dict(data,csrf=token))
    route='/?code=L1&line=1&stop=2'
    headers,page = request(route)
    expect(page.count('<article>')==2 and 'Retraso de 12 min' in page,'Consulta: L1 hacia Estación, Plaza Mayor. Dos avisos recientes.')
    expect('No hay avisos recientes' in request('/?code=L2&line=3&stop=4')[1],'Parada Mirador: estado vacío correcto.')
    expect('Location: /login.php' in request('/admin/')[0],'Invitado: el panel requiere iniciar sesión.')
    testUser={'name':'Viajero de prueba','email':'demo@example.invalid','password':'ViajeDePrueba82'}
    expect('Location: /login.php' in submit('/register.php',testUser)[0],'Registro: cuenta ficticia creada.')
    expect('Ya hay una cuenta' in submit('/register.php',testUser)[1],'Registro duplicado rechazado.')
    expect('Location: /' in submit('/login.php',testUser)[0],'Acceso: sesión de viajero iniciada.')
    expect('403' in request('/admin/')[0],'Viajero: acceso administrativo denegado.')
    data={'code':'L1','line':'1','stop':'2','type':'delay','minutes':'17','description':'Espera de prueba en Plaza Mayor.'}
    expect('403' in request('/report-create.php',data)[0],'Envío sin token rechazado.')
    expect('Introduce entre 1 y 180' in submit('/report-create.php',dict(data,minutes='0'))[1],'Validación: cero minutos rechazado.')
    expect('Location: /?' in submit('/report-create.php',data)[0],'Publicación: retraso de 17 minutos guardado.')
    expect('Retraso de 17 min' in request(route)[1],'Consulta: el nuevo aviso aparece en su parada.')
    expect('405' in request('/logout.php')[0],'La salida por GET está bloqueada.')
    own=request('/my-reports.php')[1]
    reportId=re.search(r'name="id" value="(\d+)"',own).group(1)
    submit('/my-reports.php',{'id':reportId})
    expect('Retraso de 17 min' not in request(route)[1],'Retirada: el aviso propio desaparece del listado público.')
    conn.execute("UPDATE users SET role='admin' WHERE email=?", (testUser['email'],)); conn.commit()
    submit('/login.php',testUser)
    expect('Administración de la red' in request('/admin/')[1],'Administración: panel accesible con la cuenta autorizada.')
    submit('/admin/reports.php',{'id':'1'})
    expect('Retraso de 12 min' not in request(route)[1],'Moderación: el administrador retira un aviso ajeno.')
    conn.close()
