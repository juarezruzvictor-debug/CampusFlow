# Skills de Bus a Tiempo
| Skill y ubicación | Origen | Para qué se aplicó | Tareas | Efecto comprobado |
|---|---|---|---|---|
| datos · skills/datos/SKILL.md | Propia | Revisar asociaciones, vigencia y límites de retraso | T2–T5, T8–T11 | La base rechaza asociaciones huérfanas. La consulta descarta el aviso de 130 minutos. La cancelación almacena NULL. |
| permisos · skills/permisos/SKILL.md | Propia | Revisar estado de sesión, CSRF, rol y propiedad del aviso | T6–T11 | La prueba de interfaz obtiene 403 para un viajero en administración y para una publicación sin token. La retirada ajena se rechaza. |
| interfaz · skills/interfaz/SKILL.md | Propia | Etiquetas, filtros, mensajes de error y consulta sin datos | T1, T4–T9, T12 | La página informa de cero avisos para Mirador, muestra el origen comunitario y el error de minutos junto al campo. |
