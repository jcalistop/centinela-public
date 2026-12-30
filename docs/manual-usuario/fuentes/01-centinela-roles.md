# 1. Centinela, roles y contexto

## 1.1 Qué es Centinela

**Centinela** reúne en un solo panel la consulta y la gestión de los instrumentos de evaluación de los Servicios de Salud. En la copia descrita aquí encontrarás:

- **COMGES**: compromisos e indicadores de gestión, con evaluaciones por corte.
- **Metas Sanitarias Ley 18.834, Ley 19.664 y Ley 20.707**: catálogo, resultados y documentos de cada instrumento.
- **Establecimientos** de la Red SNSS: catálogo territorial y establecimientos de Centinela.
- **Soporte**, **mensajería**, **paneles públicos** y herramientas de administración.
- **ADP (Alta Dirección Pública)**: en la copia local aparece **deshabilitado**; no forma parte del recorrido operativo de este manual.

El panel administrativo se abre en `/admin`. La entrada es la pantalla de inicio de sesión; el acceso público a los paneles nacionales está disponible desde **Paneles nacionales** y desde **Ver dashboard público** en la pantalla de ingreso.

> **Vocabulario de pantalla.** En algunos textos y pantallas técnicas verás el nombre **Voyager**. Es la base del panel de administración que usa Centinela; no es otra aplicación.

## 1.2 Los cinco perfiles

| Perfil | Ámbito típico | Capítulo |
| --- | --- | --- |
| **Visualizador** | Consulta instrumentos, resultados, establecimientos y documentos de su Servicio. No carga datos ni administra. | 3 |
| **Referente** | Registra y carga datos en los indicadores que tiene asignados, dentro de las etapas y ventanas permitidas. | 4 |
| **Control de Gestión** | Gestiona el ciclo del instrumento en su Servicio: etapas, configuración, designaciones, evaluación preliminar y final. | 5 |
| **Parametrizador** | Mantiene catálogos y parámetros globales: años, ámbitos, unidades y catálogos de instrumentos. | 6 |
| **Administrador** | Acceso global: usuarios, roles, instrumentos, Servicios de Salud, módulos, paneles públicos, configuración y herramientas. | 7 |

El perfil visible en la esquina superior del menú (por ejemplo, **Visualizador**) es el que tienes en la sesión actual. Si necesitas otro perfil, un administrador debe cambiarlo en **Usuarios**.

> **Designaciones que no son perfiles.** En Metas, una persona puede ser **responsable de establecimiento**. Esa designación habilita tareas como el convenio o las apelaciones de ese establecimiento, sin convertirla en un perfil distinto. El usuario **Agente** es una cuenta técnica de integración; no es un nivel de este recorrido.

## 1.3 Tres ejes que cambian lo que ves

### Año activo

La sesión guarda un **año de indicadores**. La mayoría de los listados, formularios y cálculos se filtran por ese año. En la cabecera del menú verás el control **Año: 2026**; cámbialo desde ahí o desde el panel principal y vuelve a entrar al módulo si no ves el dato que esperas. El capítulo 2 explica el procedimiento.

### Servicio de Salud

Los datos operativos están acotados al **Servicio de Salud** del usuario. El catálogo de establecimientos es territorial y puede explorarse en modo lectura; las mutaciones de instrumentos, configuraciones y datos siguen el Servicio del usuario. Si buscas un dato de otro Servicio, cambia el filtro del catálogo solo en las pantallas que lo permitan; no cambies tu usuario.

### Etapa vigente

Cada instrumento tiene una etapa por Servicio de Salud y año. La etapa decide qué se puede editar y qué queda en solo lectura.

| Instrumento | Secuencia de etapas |
| --- | --- |
| **COMGES** | Autoevaluación → Evaluación preliminar → Apelación → Evaluación final → Cerrado |
| **Metas** | No iniciado → Formulación → Autoevaluación → Evaluación preliminar → Apelación → Evaluación final → Cerrado |

En **Metas**, la etapa **No iniciado** no muestra el instrumento a Visualizador ni Referente; Control de Gestión y Administrador pueden preparar la configuración. En **Cerrado**, todos los perfiles quedan en solo lectura, incluidos Administrador y Control de Gestión.

Además, un instrumento puede estar deshabilitado en el catálogo o para un Servicio específico. En ese caso puede desaparecer del menú aunque tu perfil tenga permisos. Los administradores revisan **Parametrización → Instr. de evaluación** y **Módulos por servicio**; el detalle está en el capítulo 7.

## 1.4 Cuándo una acción no está disponible

Antes de pedir ayuda, revisa esta lista:

1. ¿Estás en el **año** correcto?
2. ¿Tu usuario pertenece al **Servicio de Salud** correcto?
3. ¿El **instrumento** está habilitado para tu Servicio?
4. ¿La **etapa vigente** permite esa acción?
5. ¿Tienes **asignación** al indicador o designación en el establecimiento?
6. ¿Tu **perfil** tiene el permiso correspondiente?

Si las seis respuestas son afirmativas y la acción sigue sin aparecer, crea un ticket en **Soporte** indicando año, instrumento, establecimiento o indicador, etapa vigente y una captura de pantalla sin datos personales.

