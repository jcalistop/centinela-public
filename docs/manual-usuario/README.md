# Manual de usuario de Centinela

Este directorio contiene el **Manual de usuario de Centinela — De la consulta a la administración**, versión 1.0, con corte al 29 de diciembre de 2026 y basado en la copia local v5.8.7.

## Entregable

- `Manual_de_usuario_Centinela_v1.0.pdf` — documento final, 49 páginas y 32 figuras.
- `fuentes/` — capítulos en Markdown, ordenados desde la presentación hasta los anexos.
- `capturas/` — capturas usadas en el manual.
- `estilos.css` — diseño editorial para impresión A4.
- `tools/build-pdf.mjs` — genera HTML y PDF a partir de las fuentes.
- `tools/pdf_outline.py` — lee el índice del PDF para escribir los números de página del contenido.
- `tools/capture.mjs` — recorre la copia local y toma las capturas.
- `build/manual.html` e `build/indice-paginas.json` — salidas intermedias de la compilación.

## Reconstruir el PDF

Requisitos:

- Node: ejecuta `npm ci`; `marked` y `puppeteer` están declarados como `devDependencies`.
- Navegador: Chrome o Edge. Si Chrome está en otra ruta, define `CHROME_PATH`.
- Python con `pypdf`: `python -m pip install -r docs/manual-usuario/tools/requirements.txt`. Si tu intérprete no se llama `python`, define `MANUAL_PYTHON`.

```powershell
npm run manual:build
```

El script genera `build/manual.html`, imprime un PDF de trabajo, lee su índice y vuelve a renderizar hasta que los números de página del contenido quedan estables. El resultado se copia a `Manual_de_usuario_Centinela_v1.0.pdf`.

## Volver a capturar las pantallas

Las capturas se obtuvieron de `https://centinela-public.test` con cuentas sintéticas locales:

| Perfil | Cuenta |
| --- | --- |
| Visualizador | `manual.visualizador@centinela.test` |
| Referente | `manual.referente@centinela.test` |
| Control de Gestión | `manual.cg@centinela.test` |
| Parametrizador | `manual.parametrizador@centinela.test` |
| Administrador | `manual.admin@centinela.test` |

La contraseña de esas cuentas de prueba **no se guarda en el repositorio**. Defínela solo en tu entorno local antes de ejecutar la captura:

```powershell
$env:MANUAL_CAPTURE_PASSWORD = '<contraseña-local>'
node docs/manual-usuario/tools/capture.mjs
```

Por defecto la captura apunta a `https://centinela-public.test`; puedes cambiarla con `MANUAL_CAPTURE_BASE_URL`. Para que el referente pudiera ver los flujos de carga se le asignaron, también solo en la base local, un indicador COMGES y uno de Metas. Las cuentas y asignaciones son sintéticas: no son datos ni credenciales de producción.

Al volver a capturar se retiran de la imagen los enlaces de perfil de usuarios en las fichas, se filtra el listado de Usuarios a las cuentas de ejemplo y se omite el bloque de Destacados del panel del Visualizador para no mostrar nombres de personas. Si se cambia el diseño de la aplicación, revisar primero que las pantallas de ejemplo conserven esas protecciones.

## Mantenimiento

Las reglas de negocio vigentes están en `docs/business/` y en la propia aplicación. Si cambia una etapa, un menú o una pantalla, actualiza el capítulo correspondiente de `fuentes/`, reemplaza la captura afectada y registra el cambio en la sección 8.6 del manual. Después vuelve a ejecutar la compilación para actualizar el índice y los números de página.
