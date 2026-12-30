# Acerca de este manual

**Propósito.** Este manual acompaña a las personas que usan **Centinela**, la plataforma de visualización y gestión de indicadores para los Servicios de Salud. Recorre la aplicación desde la consulta más básica hasta la administración global, ordenada según el perfil de quien la usa.

**Alcance.** Describe la **copia local de Centinela v5.8.7** observada el **29 de diciembre de 2026**, con datos de ejemplo del año 2026. Las formas de llegar a una pantalla y las acciones disponibles pueden variar según tu perfil, tu Servicio de Salud, el año activo, la etapa vigente del instrumento y la configuración de los módulos. Si algo no coincide con tu instancia, revisa primero esos factores y luego consulta con tu administrador.

| Dato del documento | Valor |
| --- | --- |
| Título | Manual de usuario de Centinela — De la consulta a la administración |
| Versión | 1.0 |
| Fecha de corte | 29 de diciembre de 2026 |
| Plataforma descrita | Centinela v5.8.7, copia local |
| Perfiles | Visualizador, Referente, Control de Gestión, Parametrizador y Administrador |
| Fuentes | Interfaz de la copia local y documentación de negocio del repositorio |

## Cómo leer este manual

El manual se organiza en una secuencia de **menor a mayor alcance**. Los primeros capítulos son transversales; después, cada perfil tiene su propio capítulo con las tareas que le son propias.

- Los **botones y textos de pantalla** se nombran como aparecen en la interfaz, por ejemplo **Guardar** o **Cargar datos**.
- Las **rutas del panel** se muestran en `monoespaciado`, por ejemplo `/admin/compromisos`.
- Cada procedimiento indica qué hacer y qué resultado esperar. Cuando corresponde, agrega una advertencia o un consejo.
- Las capturas son ilustrativas. Se tomaron con cuentas de prueba y datos de ejemplo; en las fichas y listados se omitieron nombres y correos de personas.

> **Antes de dar por supuesto que algo «no funciona»:** confirma que estás en el **año correcto**, que perteneces al **Servicio de Salud** del dato que buscas, que el **instrumento está habilitado** para ese Servicio y que la **etapa vigente** permite la acción. En los capítulos finales encontrarás una lista de verificación y las preguntas frecuentes.

## Ruta de lectura recomendada

| Perfil | Capítulos sugeridos | Empieza por |
| --- | --- | --- |
| **Visualizador** | 1 → 2 → 3 → 8 | Primeros pasos y consulta de instrumentos |
| **Referente** | 1 → 2 → 3 → 4 → 8 | Consulta y carga de datos de su ámbito |
| **Control de Gestión** | 1 → 2 → 3 → 5 → 8 | Configuración y cierre del ciclo de su Servicio |
| **Parametrizador** | 1 → 2 → 6 → 8 | Catálogos y parámetros globales |
| **Administrador** | 1 → 2 → 7 → 8 | Administración de la plataforma |
| **Visitante público** | Anexo «Paneles nacionales» | Consulta pública sin sesión |

> **No es una jerarquía.** Los perfiles no son cargos ni niveles de jefatura: son ámbitos de permiso distintos. Un perfil con más alcance no necesariamente puede hacer todo lo de otro. Además, «responsable de establecimiento» es una **designación dentro de Metas**, no un perfil independiente.

## Una idea que aparece en todo el manual

La misma pantalla puede mostrar u ocultar acciones según el rol y la etapa. Cuando una acción no aparece, no siempre es un error: primero revisa la sección «Tres ejes que cambian lo que ves» del capítulo 1. Si necesitas que te asignen un indicador, un establecimiento o un permiso, solicítalo por el módulo **Soporte** o a tu Control de Gestión.

