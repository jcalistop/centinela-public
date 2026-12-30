# 4. Referente: registrar datos de su ámbito

## 4.1 Qué hace este perfil

El **Referente** registra información en los indicadores que Control de Gestión le asigna. Su trabajo principal es cargar evaluaciones y medios de verificación en COMGES y datos periódicos en Metas. También puede tener un ámbito de **responsable de establecimiento** si fue designado para un centro.

Antes de cargar, verifica siempre:

1. el **año activo** en la cabecera;
2. que el indicador muestre tu nombre entre sus **referentes** o que tengas la designación correspondiente;
3. la **etapa vigente** del instrumento;
4. que la fecha de apertura y la pestaña o corte estén habilitados.

Si el botón **Cargar datos**, **Agregar** o el lápiz de edición no aparecen, no insistas: revisa esos cuatro puntos o solicita la asignación a Control de Gestión.

## 4.2 COMGES: registrar una evaluación

1. Entra a **COMGES** y busca el indicador asignado en la pestaña **Compromisos**.
2. Pulsa **Ver**. En **Resultados del indicador**, ubica el corte o componente habilitado (por ejemplo, *1er Monitoreo*).
3. En la fila **Autoevaluación (Referente)** pulsa el botón de lápiz para editar el registro existente o para crear uno.
4. Completa los campos que la pantalla deje editar. Verás **Numerador (A)**, **Denominador (B)**, **Resultado (A/B) x 100**, **Meta**, **Cumplimiento** y **Observaciones**. El resultado y el puntaje se relacionan con la tabla de sensibilidad del indicador.
5. Revisa los valores y pulsa **Guardar**.

![Detalle COMGES desplazado a la sección Carga de medios de verificación y Evaluación de la acción.](../capturas/referente-comges-detalle.png)

![Formulario Editar Evaluación COMGES con numerador, denominador, resultado, meta, cumplimiento y observaciones.](../capturas/referente-comges-evaluacion.png)

**Resultado esperado:** el registro queda asociado al corte y al indicador, y vuelve a aparecer en la tabla de resultados.

> **Etapas COMGES.** La carga del referente corresponde a **Autoevaluación**. En **Evaluación preliminar** y **Evaluación final** el referente queda en solo lectura; en **Apelación** puede cargar los medios de apelación cuando la ventana lo permite; en **Cerrado** todo queda en solo lectura.

## 4.3 COMGES: agregar medios de verificación

1. En el detalle del indicador, baja hasta **Carga de medios de verificación para [corte]**.
2. Pulsa **Agregar** en el corte o acción correspondiente.
3. Revisa la información de la orientación técnica que muestra la pantalla: compromiso, indicador, corte, número de acción y tipo de medio.
4. Escribe una **Descripción del archivo** que permita reconocerlo y adjunta el archivo en **Carga del Archivo** (hasta 50 MB).
5. Pulsa **Guardar**.

![Formulario Añadir Medio de verificación de COMGES, con contexto, descripción y carga de archivo.](../capturas/referente-comges-medio.png)

El tipo de verificable que se muestra en la copia es **EVALUACION**. Usa el formulario que la misma pantalla te ofrezca para el corte y la etapa; no cambies manualmente el tipo de verificable.

> **Ventanas y cortes.** La asignación del indicador no es suficiente por sí sola. Control de Gestión define las **fechas de apertura y cierre**, los cortes habilitados y las **pestañas editables por referente**. Si la fecha está cerrada o el corte no está habilitado, la acción no aparecerá.

## 4.4 Metas: cargar datos

En Metas, la carga se organiza por **establecimiento y período** (mensual, trimestral, semestral o anual, según el campo). La unidad de carga puede ser un establecimiento o una unidad interna en la Ley 20.707.

### Entrar a la carga del indicador

1. Selecciona la ley de Metas que corresponda (**18.834**, **19.664** o **20.707**).
2. En **Catálogo**, ubica el indicador y pulsa **Ver indicador**.
3. En la ficha o en la pestaña **Desempeño** pulsa **Cargar datos**.

![Página Carga de datos de un indicador de Metas: configuración de carga, carga masiva y lista de establecimientos.](../capturas/referente-metas-carga.png)

La parte superior muestra la **Configuración de carga para su Servicio de Salud** y la **Fórmula de cálculo**. Si falta la configuración de tipos de entrada o agregación, la carga no estará disponible hasta que Control de Gestión la complete.

### Carga masiva con plantilla XLSX

1. Pulsa **Descargar plantilla XLSX**.
2. Completa la plantilla fuera de Centinela y guarda los cambios.
3. En **Carga masiva de datos**, selecciona el archivo actualizado y pulsa **Procesar archivo**. El tamaño máximo es 5 MB por archivo.
4. Revisa el mensaje de resultado. Si hay errores, corrige las filas indicadas y repite el proceso.

### Carga manual mes a mes

1. En **Carga manual**, busca el establecimiento y pulsa **Carga manual** en su fila.
2. En la pantalla **Carga mensual**, completa los campos de cada mes.
3. Pulsa **Guardar mes** en la fila del mes que estás editando.
4. Repite el proceso para cada mes o período que necesites.

![Carga mensual de un establecimiento, con estado por mes y botón Guardar mes.](../capturas/referente-metas-carga-mensual.png)

La columna **Estado** te ayuda a revisar: **Vacío** (sin datos), **Listo** (cargado), **Incompleto** (falta alguna variable) y **Error** (por ejemplo, divisor cero). Completa todas las variables del mes —**0 es un valor válido**— o deja todas vacías para vaciar el período.

> **Antes de guardar.** Verifica el establecimiento, el mes, la variable A/B y que estás en el año correcto. Los cambios manuales se guardan **por mes**; no hay un botón general para todos los meses.

## 4.5 Metas: responsable de establecimiento

La designación de **responsable de establecimiento** la realiza Control de Gestión (o Administrador) y es independiente de ser referente de un indicador.

- En **Formulación**, la persona designada puede seleccionar los indicadores en convenio y definir sus ponderaciones, guardar el borrador y enviar el convenio. Al salir de Formulación, el convenio queda congelado.
- En **Apelación**, la persona designada puede registrar apelaciones por indicador, con motivo, tipo de causa y adjuntos.
- Si no tienes la designación, no verás esas acciones aunque sí veas el indicador como referente.

La designación y la configuración de establecimientos se revisan en el capítulo 5, desde la mirada de Control de Gestión.

## 4.6 Soporte y cierre de tareas

El Referente puede crear y revisar sus propios tickets de Soporte igual que un Visualizador. Usa el contexto del ticket para indicar año, instrumento y establecimiento si el problema es de carga.

Checklist antes de cerrar una carga:

- [ ] El año y el Servicio son correctos.
- [ ] El indicador está asignado y la etapa permite editar.
- [ ] La fecha está abierta y el corte o pestaña está habilitado.
- [ ] Los valores se guardaron y aparecen al volver a entrar.
- [ ] Si hubo una carga masiva, revisé los errores y volví a procesar la plantilla corregida.
- [ ] Si necesité ayuda, el ticket incluye año, instrumento, establecimiento o indicador y la etapa vigente.

