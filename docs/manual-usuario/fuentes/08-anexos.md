# 8. Anexos

## 8.1 Glosario breve

| Término | Significado |
| --- | --- |
| **Año activo** | Año de indicadores guardado en la sesión; filtra listados, formularios y cálculos |
| **Servicio de Salud (SS)** | Institución a la que pertenece el usuario y que acota los datos operativos |
| **Instrumento** | Conjunto de indicadores y reglas: COMGES o una de las leyes de Metas |
| **COMGES** | Compromisos de Gestión; ciclo con cortes y evaluaciones por acción |
| **Metas** | Metas Sanitarias Ley 18.834, 19.664 o 20.707; se organizan por establecimiento o unidad |
| **Etapa vigente** | Fase del ciclo del instrumento para un Servicio y año; controla permisos y solo lectura |
| **Corte** | Período de medición COMGES dentro del año; agrupa acciones y evaluaciones |
| **Convenio** | Selección y ponderación de indicadores de Metas para un establecimiento |
| **Responsable de establecimiento** | Persona designada para operar convenio, carga acotada y apelaciones de un centro |
| **Medio de verificación** | Archivo o registro que respalda una evaluación COMGES |
| **Evaluación preliminar / final** | Evaluaciones externas registradas por CG/Administrador en las etapas correspondientes |
| **S/I** | Sin información: no hay resultado disponible para ese corte o indicador |

## 8.2 Preguntas frecuentes

**No veo un módulo que debería ver.**  
Revisa tu perfil, el año activo, el Servicio de Salud, la etapa del instrumento y si el módulo está habilitado para tu Servicio. Un administrador puede revisar **Módulos por servicio** e **Instr. de evaluación**.

**Me aparece un error 403 (No autorizado).**  
Tu sesión es válida, pero tu perfil no tiene permiso para esa pantalla o el módulo no está habilitado para tu Servicio. No cierres sesión de inmediato: vuelve al inicio y consulta con tu referente o administrador.

**Veo un error 500 o una pantalla en blanco.**  
Anota la dirección y el mensaje que aparece. Vuelve al inicio y repórtalo por **Soporte** con la URL, el año, el instrumento y la etapa. No repitas una acción de borrado o guardado masivo sin antes confirmar el estado.

**No aparece el botón Cargar datos, Agregar o el lápiz de edición.**  
Revisa que estés asignado al indicador, que el establecimiento o la designación corresponda, que la etapa permita editar, que la fecha esté abierta y que la pestaña o corte esté habilitado.

**Cambié de año y los datos no aparecen.**  
El contenido está filtrado por el año activo. Confirma la cabecera, vuelve a entrar al módulo y revisa si el instrumento tiene datos para ese año.

**¿Puedo descargar los medios de verificación COMGES siendo Visualizador?**  
No. El perfil Visualizador está limitado a consulta y no descarga medios de verificación. Los documentos normativos se consultan en las pestañas **Documentos** de los instrumentos.

**¿Qué hago si el resultado es distinto al que esperaba?**  
Revisa primero año, indicador, corte o período, numerador y denominador. La tabla de sensibilidad explica cómo se obtiene el puntaje. Si el dato parece incorrecto, crea un ticket en **Soporte** con la evidencia.

**¿Puedo crear un ticket si soy Referente?**  
Sí. Puedes crear y revisar tus propios tickets. En la descripción incluye año, instrumento, establecimiento o indicador, etapa y una captura acotada.

**¿Los destacados y las bitácoras muestran nombres de personas?**  
En las capturas de este manual se omitieron los datos personales. En la operación real, esos bloques pueden mostrar el autor de la nota o bitácora; comparte capturas solo cuando sea necesario.

## 8.3 Paneles nacionales: la vista pública

![Portada pública de Centinela, con acceso a los paneles de información nacional.](../capturas/publico-landing.png)

Desde **Paneles nacionales** o desde **Ver dashboard público** se abre la portada pública de Centinela. No requiere iniciar sesión. Allí se presentan los paneles nacionales curados y la información pública del Servicio; para publicar o editar un panel se necesita acceso al panel de administración.

## 8.4 ADP y cuentas técnicas

- **ADP**: en la copia local aparece deshabilitado. No uses flujos de ADP como parte de este manual. Cuando el módulo se reactive, revisa su documentación y configuración vigente.
- **Agente**: el usuario técnico **Agente** no es un perfil del recorrido. Se usa para integraciones y API. La documentación técnica está fuera de este manual.

## 8.5 Buenas prácticas y seguridad

1. Revisa el **año** y el **Servicio** antes de cualquier carga o decisión.
2. Usa contraseñas individuales; no compartas tu sesión.
3. Cierra sesión en equipos compartidos.
4. En cargas masivas, descarga la plantilla, valida el formato y conserva una copia del archivo enviado.
5. Ante una acción destructiva —excluir establecimientos, limpiar autoevaluaciones, borrar usuarios o cambiar configuraciones— confirma con el equipo responsable.
6. Adjunta en Soporte solo la evidencia necesaria y sin datos personales innecesarios.
7. Si cambias un catálogo o un parámetro global, deja registro del motivo y del valor anterior.

## 8.6 Control de versiones del documento

| Versión | Fecha | Cambios |
| --- | --- | --- |
| 1.0 | 29-12-2026 | Primera edición. Recorrido por rol desde Visualizador hasta Administrador. Capturas de la copia local v5.8.7. |

> **Mantenimiento.** Cuando cambie una pantalla, un botón o una regla de negocio, actualiza primero el capítulo afectado, vuelve a capturar la pantalla y registra el cambio en esta tabla. Las fuentes de reglas del repositorio y la propia aplicación prevalecen sobre este documento.
