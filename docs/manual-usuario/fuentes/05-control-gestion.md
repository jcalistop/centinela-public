# 5. Control de Gestión: conducir el ciclo

## 5.1 Qué hace este perfil

**Control de Gestión (CG)** conduce la operación del instrumento en su Servicio de Salud. Según el módulo, sus tareas típicas son:

- cambiar la **etapa vigente** de Metas y mantener su configuración estructural;
- designar **responsables de establecimiento** y revisar convenios;
- configurar los indicadores COMGES de su Servicio, asignar referentes y administrar fechas y pestañas editables;
- registrar evaluaciones **preliminares y finales**, recargar resultados y hacer cargas masivas;
- gestionar documentos, soporte y mensajería de su Servicio.

CG trabaja con el **Servicio de Salud de su usuario**. No debe asumir que sus acciones alcanzan a otro Servicio; para eso se requiere un perfil con alcance global.

## 5.2 Metas: cambiar la etapa vigente

![Pestaña Configuración de Metas 18.834 como Control de Gestión: etapa vigente, motivo de retroceso, leyenda del ciclo y parámetros.](../capturas/cg-metas-configuracion.png)

1. Abre la ley de Metas que corresponda (**18.834**, **19.664** o **20.707**).
2. Pulsa la pestaña **Configuración**.
3. En **Etapa vigente**, revisa la etapa actual y elige la nueva en **Cambiar etapa**.
4. Si vas a **retroceder**, escribe el **Motivo (obligatorio al retroceder)**. El sistema exige un motivo y lo deja registrado.
5. Pulsa **Actualizar etapa**.
6. Si necesitas recalcular después de cargar o corregir datos, usa **Recalcular resultados**. Cuando existan transiciones previas, verás también **Historial de etapas (N)**.

**Resultado esperado:** la etapa cambia para el Servicio y el año activos. Los permisos de visualización y edición se ajustan a la nueva etapa; en **Cerrado** todo queda en solo lectura.

| Etapa | Efecto principal |
| --- | --- |
| **No iniciado** | Visualizador y Referente no ven el instrumento; CG prepara la configuración |
| **Formulación** | Se habilitan establecimientos, convenios y responsables; la carga puede iniciar si se cumplen las condiciones |
| **Autoevaluación** | Referentes cargan datos; el convenio queda congelado |
| **Evaluación preliminar** | CG registra la evaluación externa; los demás quedan en lectura |
| **Apelación** | Los responsables designados registran apelaciones |
| **Evaluación final** | CG registra la evaluación final y se resuelven apelaciones |
| **Cerrado** | Solo lectura para todos los perfiles |

> **Antes de avanzar de etapa.** Revisa que los establecimientos incluidos, los indicadores aplicables, los referentes y los responsables estén configurados. En **Cerrado** ya no se puede editar.

## 5.3 Metas: configurar establecimientos y responsables

![Configurar establecimientos de Metas 18.834: 11 de 11 establecimientos incluidos, con acciones por fila.](../capturas/cg-metas-establecimientos.png)

1. Desde la pestaña **Configuración** de Metas, pulsa **Configurar establecimientos**.
2. Revisa la frase de avance («X de Y establecimientos incluidos») y cada fila.
3. En **Responsables**, usa **Agregar** para designar a la persona responsable del establecimiento.
4. En **Adosados**, agrega o revisa los centros cuyos datos se suman al establecimiento madre.
5. En **Indicadores**, abre la configuración de indicadores aplicables, meta efectiva, agrupación en el Servicio, convenio y ponderaciones.
6. Usa **Excluir** o **Incluir** para dejar un centro dentro o fuera de la medición. Si ya existen resultados cargados, se pedirá confirmación.

La designación de responsable habilita, si la etapa lo permite, la gestión del convenio y las apelaciones en ese establecimiento. No cambia el perfil del usuario.

> **Etapa y configuración estructural.** En **No iniciado** la configuración estructural está bloqueada; en **Final** y **Cerrado** queda en solo lectura. Si la pantalla no te deja editar, confirma primero la etapa vigente.

## 5.4 COMGES: configurar y operar su Servicio

![Menú Acciones de COMGES como Control de Gestión, con configuración, descarga, carga masiva, fechas y pestañas editables.](../capturas/cg-comges-acciones.png)

Desde **COMGES → Acciones** se accede a las operaciones del Servicio:

- **Configurar COMGES**: abre la configuración del tipo de indicador para el Servicio. Permite revisar **Habilitado**, **Etapa vigente**, **Tipo de evaluación**, **Texto enriquecido** y **Panel Minsal (URL)** y guardar.
- **Descarga masiva**: descarga de evaluaciones del instrumento.
- **Carga masiva de resultados**: importa una planilla XLSX para el tipo de evaluación que elijas.
- **Asignación masiva de fechas**: fija fechas de apertura y cierre para los indicadores del Servicio.
- **Pestañas editables (referente)**: define qué pestañas o cortes puede editar cada referente.
- **Limpiar autoevaluaciones**: borra autoevaluaciones cargadas. Es una acción destructiva: úsala solo con autorización y respaldo.

### Configurar un indicador COMGES

1. En **COMGES → Compromisos**, abre el indicador con **Ver**.
2. Pulsa **Configurar Indicador**.
3. En **Referentes asignados**, marca las personas que operarán el indicador. Si corresponde, activa **Notificar a referentes**.
4. Define **Fecha Apertura** y **Fecha Cierre**, o marca **Mantener Abierto** cuando corresponda.
5. En **Pestañas editables por referente**, selecciona los cortes o pestañas que podrán editar.
6. Pulsa **Guardar**.

**Resultado esperado:** los referentes seleccionados podrán operar el indicador cuando la etapa y las fechas lo permitan.

### Carga masiva de resultados

![Pantalla Carga masiva de resultados COMGES: selección del tipo de evaluación, descarga de plantilla e importación XLSX.](../capturas/cg-comges-carga-masiva.png)

1. En **COMGES → Acciones**, elige **Carga masiva de resultados**.
2. Selecciona el **tipo de evaluación**: **Autoevaluación**, **Preliminar** o **Final**.
3. Pulsa **Descargar XLSX con datos actuales** para obtener la planilla.
4. Completa o corrige la planilla y selecciona el archivo actualizado.
5. Pulsa **Enviar a cola**. El archivo debe pesar como máximo 5 MB.
6. Revisa el correo de resultado. La importación se procesa en segundo plano e informa las filas con error.

> **Verifica antes de importar.** Confirma el año activo, el tipo de evaluación y la etapa. Una carga preliminar o final no se reemplaza por una autoevaluación: son registros distintos.

### Registrar evaluación preliminar y final

En **COMGES**, las evaluaciones **Preliminar** y **Final** se registran como tipos de evaluación distintos de la Autoevaluación. Usa la carga masiva o la edición del registro del indicador según la etapa vigente. En **Metas**, CG registra la evaluación preliminar y final por indicador-establecimiento desde la ficha del indicador en la etapa correspondiente. En ambas, los demás perfiles quedan en solo lectura.

## 5.5 Soporte y mensajería

### Bandeja de Soporte

Como CG puedes revisar la bandeja de tu Servicio, abrir los tickets, responder, cambiar el estado y asignarlos a un referente cuando el permiso lo permita. La bandeja se organiza por estados **Abierto**, **En curso**, **Resuelto**, **Cerrado** y **Todos**.

### Enviar mensajería

![Pantalla Enviar mensajería de Control de Gestión, con audiencia limitada al Servicio, asunto, mensaje y acciones.](../capturas/cg-mensajeria.png)

1. Entra a **Usuarios → Mensajería**, o abre `/admin/mensajeria`.
2. Elige la **Audiencia**. Para CG, las opciones típicas son los usuarios de un Servicio de Salud o los referentes de un Servicio.
3. Completa **Asunto** y **Mensaje** con el editor.
4. Pulsa **Calcular destinatarios** para revisar el alcance.
5. Pulsa **Confirmar y encolar**. El envío se procesa en cola.
6. En **Mensajería enviada** revisa el estado, el total y los envíos fallidos.

CG ve las campañas de su Servicio. No puede elegir «todos los usuarios registrados»: ese alcance es de Administrador.

## 5.6 Lista de verificación de cierre

- [ ] Los establecimientos y responsables de Metas están designados.
- [ ] Los referentes de COMGES están asignados y notificados.
- [ ] Las fechas y pestañas editables están configuradas.
- [ ] La etapa vigente es la correcta para el momento del ciclo.
- [ ] Las cargas y evaluaciones se registraron en el tipo correcto.
- [ ] Los resultados se recalcularon o recargaron después de la última corrección.
- [ ] Antes de cerrar, los equipos confirman que no quedan cargas pendientes.
- [ ] Todo quedó en solo lectura al pasar a **Cerrado**.
