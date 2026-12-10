"""Recorrido completo contra una instalación de prueba recién sembrada."""
import os
import secrets
import subprocess
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

url = os.environ.get("BUS_TEST_URL", "http://127.0.0.1:8000")
options = webdriver.ChromeOptions()
options.add_argument("--headless=new")
options.add_argument("--no-sandbox")
browser = webdriver.Chrome(options=options)
browser.implicitly_wait(3)

def visit(path):
    browser.get(url + path)

def field(key):
    return browser.find_element(By.ID, key)

def button(label):
    submit(browser.find_element(By.XPATH, f"//button[normalize-space(.)='{label}']"))

def submit(control):
    previous_page = browser.find_element(By.TAG_NAME, "html")
    control.click()
    WebDriverWait(browser, 10).until(EC.staleness_of(previous_page))

def shown(text):
    WebDriverWait(browser, 10).until(EC.text_to_be_present_in_element((By.TAG_NAME,"body"),text))

def choose(key, value):
    Select(field(key)).select_by_value(value)

def route(code="L1", line="1", stop="2"):
    choose("code", code)
    choose("line", line)
    choose("stop", stop)

def login(email, password):
    visit("/login.php")
    field("email").send_keys(email)
    field("password").send_keys(password)
    button("Entrar")

def account(alias):
    email = f"{alias}-{secrets.token_hex(4)}@example.invalid"
    password = secrets.token_urlsafe(16)
    visit("/register.php")
    field("name").send_keys(alias)
    field("email").send_keys(email)
    field("password").send_keys(password)
    button("Crear cuenta")
    shown("Cuenta creada")
    return email, password

try:
    visit("/")
    assert not field("line").is_enabled()
    route()
    button("Consultar avisos")
    shown("Retraso de 12 min")
    shown("Cancelación")
    assert len(browser.find_elements(By.TAG_NAME, "article")) == 2
    route("L2", "3", "4")
    button("Consultar avisos")
    shown("No hay avisos recientes")
    browser.set_window_size(360, 800)
    assert browser.execute_script("return document.documentElement.scrollWidth <= innerWidth")
    browser.set_window_size(1200, 900)
    print("Visitante: filtros, caducidad, resultados y vista móvil.")

    email, password = account("viajero")
    login(email, password)
    visit("/admin/")
    assert "Administración de la red" not in browser.page_source
    for kind in ("delay", "cancellation"):
        visit("/report-create.php")
        route()
        choose("type", kind)
        if kind == "delay":
            field("minutes").send_keys("17")
        else:
            assert not field("minutes").is_enabled()
        field("description").send_keys("Prueba de " + kind)
        button("Publicar aviso")
        shown("Prueba de " + kind)
    visit("/my-reports.php")
    shown("Retraso de 17 min")
    submit(browser.find_element(By.XPATH,"//article[contains(.,'Prueba de delay')]//button"))
    assert "Prueba de delay" not in browser.page_source
    button("Salir")
    print("Viajero: registro, acceso, permisos, publicación de ambos tipos y retirada.")

    email, password = account("administrador")
    subprocess.run(["php", "scripts/make-admin.php", email], check=True)
    login(email, password)
    visit("/admin/")
    for key, value in (("line-code","L9"),("line-name","Circular de prueba"),("direction","Centro")):
        field(key).send_keys(value)
    button("Guardar línea")
    shown("Cambios guardados")
    field("stop-code").send_keys("PX")
    field("stop-name").send_keys("Biblioteca")
    button("Guardar parada")
    Select(field("route-line")).select_by_visible_text("L9 · Centro")
    Select(field("route-stop")).select_by_visible_text("Biblioteca")
    field("order").send_keys("1")
    button("Guardar posición")
    shown("1. Biblioteca")
    browser.find_element(By.PARTIAL_LINK_TEXT,"PX").click()
    field("stop-name").clear()
    field("stop-name").send_keys("Biblioteca Norte")
    button("Guardar parada")
    shown("Biblioteca Norte")
    browser.find_element(By.PARTIAL_LINK_TEXT,"L9 · Circular").click()
    browser.find_element(By.NAME,"active").click()
    button("Guardar línea")
    shown("(inactiva)")
    visit("/admin/reports.php")
    submit(browser.find_element(By.XPATH,"//article[contains(.,'Prueba de cancellation')]//button"))
    shown("Revisión completada")
    assert "Prueba de cancellation" not in browser.page_source
    print("Administración: alta, edición, asociación, desactivación de línea y moderación.")
finally:
    browser.quit()
