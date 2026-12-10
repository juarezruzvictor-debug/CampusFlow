# Skills utilizadas
Las tres instrucciones son originales de esta entrega, generadas por el agente como propuesta para el equipo (no descargadas). Se aplicaron los criterios indicados durante la implementación y comprobación; queda que el equipo revise y adopte al menos una como propia.

| Skill | Origen | Para qué se usó | Tareas | Efecto observado |
|---|---|---|---|---|
| [pruebas](skills/pruebas/SKILL.md) | Propia propuesta | Casos Node y regresión DOM simulada | T03–T12 | Se comprobó el modelo, búsqueda, persistencia y flujos en DOM simulado. |
| [accesibilidad](skills/accesibilidad/SKILL.md) | Propia propuesta | Etiquetas y teclado | T06, T11 | Se verificó el rechazo de título en blanco y retorno del foco simulado; Escape real pendiente. No es una auditoría WCAG completa. |
| [diseno](skills/diseno/SKILL.md) | Propia propuesta | Jerarquía, tarjetas, métricas, adaptación | T05, T10 | Se comprobó el número de columnas y la regla CSS para móvil; falta prueba visual real. |

En T13–T14 se reutilizaron las tres instrucciones: regresión del filtro combinado y reinicio, controles etiquetados y foco CSS, y diseño sin recursos externos. Se añadió una prueba de igualdad de recursos del HTML autónomo. La revisión visual sigue pendiente.

En T15–T17: pruebas de límites de fechas y carga de trabajo, regresión DOM del filtro y cambio de vista, controles etiquetados con aria-pressed y reglas responsive. La comprobación de contraste visual y teclado en navegador real sigue pendiente.

T18–T20: la skill de diseño se aplicó a la nueva portada y variables de tema; la de accesibilidad al botón de tema con `aria-pressed` y contador con `role=status`; la de pruebas a la alternancia de tema, preferencia local y restauración de filtros en el DOM simulado. No se realizó una auditoría visual en navegador real.
