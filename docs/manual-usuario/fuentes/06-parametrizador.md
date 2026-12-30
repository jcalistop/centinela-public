# 6. Parametrizador: catálogos globales

## 6.1 Qué hace este perfil

El **Parametrizador** mantiene la definición global de los instrumentos y los catálogos que usan todos los Servicios de Salud. No conduce el ciclo de un Servicio ni opera la carga diaria de datos: eso corresponde a Control de Gestión y a los referentes.

En la copia local, su menú incluye **Parametrización** con **Años**, **Ámbitos de indicadores** y **Unidades (metas)**, además de los catálogos de **COMGES** y **Metas**. Los permisos de una instalación pueden variar; si una pantalla no está disponible para tu cuenta, valida el alcance con un administrador.

## 6.2 Años

![Listado de Años en Parametrización: año, año por defecto y acciones.](../capturas/param-anios.png)

1. Abre **Parametrización → Años**.
2. Revisa la lista. La columna **Año por defecto** indica cuál se usa al iniciar una sesión nueva.
3. Usa **Crear**, **Editar** o **Ver** según necesites.

El año es una de las claves del contexto de toda la aplicación. Un cambio de año por defecto, o la creación de un año nuevo, afecta a la operación de todos los Servicios. Coordínalo antes con Control de Gestión y con Administrador.

## 6.3 Ámbitos de indicadores

![Listado de Ámbitos de indicadores con nombre, slug, orden y estado activo.](../capturas/param-ambitos.png)

1. Abre **Parametrización → Ámbitos de indicadores**.
2. Usa **Crear** para agregar un ámbito o **Editar** para ajustar nombre, slug, orden o estado.
3. Usa **Orden** para cambiar la secuencia en que aparecen los ámbitos en los filtros de COMGES y Metas.

Los ámbitos se usan como filtros y agrupaciones en los catálogos de los instrumentos. Antes de desactivar un ámbito, revisa si está siendo usado en catálogos vigentes.

## 6.4 Unidades (metas)

1. Abre **Parametrización → Unidades (metas)**.
2. Revisa código, nombre, estado habilitado y orden de las unidades.
3. Crea o edita una unidad cuando el catálogo de Metas lo requiera.

Las unidades se usan en la configuración de indicadores de Metas, especialmente en instrumentos con medición por unidad interna. Un cambio de nombre o de estado impacta la configuración de los Servicios.

## 6.5 Catálogo COMGES

![Catálogo de Compromisos de gestión como Parametrizador, con los botones Agregar compromiso y Ordenar COMGES.](../capturas/param-compromisos.png)

En **COMGES** el Parametrizador ve acciones para mantener el catálogo global:

- **Agregar compromiso** crea un compromiso nuevo.
- **Ordenar COMGES** cambia el orden de los compromisos en el catálogo.
- Desde el detalle de un compromiso o indicador se revisan sus indicadores, cortes, acciones, ponderaciones y tablas de sensibilidad.

Como el catálogo es común a todos los Servicios, un cambio afecta a todos los años y Servicios que lo usan. Hazlo solo con la orientación técnica vigente y con respaldo del equipo de Control de Gestión.

> **Alcance global, no del Servicio.** La configuración de fechas, referentes o pestañas de un Servicio concreto es una tarea de Control de Gestión (capítulo 5), no de Parametrizador.

## 6.6 Catálogo de Metas

En cada ley de Metas (**18.834**, **19.664** y **20.707**), el Parametrizador tiene acceso al catálogo global y encuentra:

- **Nuevo** y **Ordenar** en la vista de catálogo;
- la pestaña **Configuración**, con parámetros del instrumento y umbrales globales cuando correspondan;
- la ficha de cada indicador, con sus campos, fórmulas, metas y ámbitos.

1. Abre la ley de Metas que necesitas.
2. Si vas a crear un indicador, pulsa **Nuevo** y completa la ficha con la información de la orientación técnica.
3. Si vas a ajustar un indicador existente, usa **Ver indicador** y revisa sus datos antes de editar.
4. Si cambias parámetros globales, revisa la pestaña **Configuración** y guarda con los botones disponibles.

> **Los cambios globales requieren cuidado.** Un error en un catálogo o en un parámetro puede afectar a todos los Servicios y a todos sus resultados. Verifica la fuente y, cuando exista, la validación de Control de Gestión.

## 6.7 Lista de verificación del Parametrizador

- [ ] El cambio pertenece a un catálogo o parámetro global, no a un Servicio en particular.
- [ ] Revisé la orientación técnica o la fuente vigente.
- [ ] Confirmé que el cambio no duplica un código, nombre o slug existente.
- [ ] Si toqué un año por defecto, avisé a Administrador y a Control de Gestión.
- [ ] El cambio quedó guardado y la lista lo refleja.
- [ ] Dejé registrado el motivo del cambio para el equipo que revisa la versión siguiente.
