# 7. Administrador: gobierno de la plataforma

## 7.1 Alcance y panel de administración

El **Administrador** tiene alcance global y acceso a la configuración de la plataforma. Su panel no es el resumen de cumplimiento de un Servicio, sino un panel de administración.

![Panel principal de un Administrador: uso del sistema, gráficos y bloque de Deploy.](../capturas/dashboard-admin.png)

En el panel verás:

- **Uso del sistema:** indicadores de visitas y actividad de los últimos días.
- **Tablas / Salud del sistema / Vista operativa:** acceso a la información de uso y estado.
- **Deploy:** estado del despliegue, rama, integración continua, historial y botón para solicitar un deploy cuando está habilitado.

> **El panel Deploy no es una tarea cotidiana.** No solicites un despliegue sin coordinar con el equipo responsable y sin revisar el estado del CI y de la rama. Un error aquí puede afectar a toda la plataforma.

## 7.2 Usuarios y roles

![Listado de Usuarios como Administrador. La captura está filtrada a cuentas de ejemplo para no mostrar datos personales.](../capturas/admin-usuarios.png)

En **Usuarios** puedes:

- **Crear** una cuenta y asignarle un rol.
- Buscar o filtrar la tabla y usar **Editar** o **Ver** en cada fila.
- Usar **Borrado masivo** o **Borrar** con cuidado.
- Entrar a **Mensajería** desde el botón superior derecho.

Al crear o editar una cuenta, revisa especialmente el **rol**, el **Servicio de Salud** y los datos de contacto. Un rol equivocado puede permitir u ocultar acciones. Si cambias un permiso o rol, pide a la persona que vuelva a iniciar sesión y que confirme que ve lo esperado.

![Listado de Roles: admin, agente, parametrizador, referente, visualizador y control-gestion.](../capturas/admin-roles.png)

En **Roles** están los seis roles disponibles: **Administrador**, **Control de Gestión**, **Parametrizador**, **Referente**, **Visualizador** y **Agente**. No crees roles adicionales sin un diseño de permisos y una validación de la matriz de accesos.

> **Borrar un usuario no es lo mismo que desactivar su acceso.** Antes de eliminar una cuenta, revisa si tiene actividad, tickets, asignaciones o referencias en instrumentos. Si solo necesita dejar de operar, evalúa el cambio de rol o el retiro de asignaciones.

## 7.3 Instrumentos, Servicios de Salud y módulos

### Tipos de indicador

![Listado de Tipos de indicador con clave, nombre, ruta, estado y acciones.](../capturas/admin-instrumentos.png)

En **Parametrización → Instr. de evaluación** se mantiene el catálogo de instrumentos (COMGES y las leyes de Metas). El campo **Estado** permite habilitar o deshabilitar el instrumento. Si el instrumento está deshabilitado en el catálogo, **ningún perfil lo ve**, aunque sea Administrador. En la copia local, ADP aparece deshabilitado.

### Servicios de Salud

![Listado de Servicios de Salud con código, nombre, estado habilitado, logo y acceso a módulos por servicio.](../capturas/admin-servicios.png)

En **Servicios de Salud** se revisan los códigos y nombres de cada Servicio, su estado habilitado, su logo y el acceso a **Módulos por servicio**. El módulo de cada Servicio debe quedar configurado antes de que sus usuarios operen el año.

### Módulos por servicio

![Pantalla Módulos por servicio: matriz de Servicios de Salud y módulos disponibles.](../capturas/admin-modulos.png)

En **Módulos por servicio** se habilita o deshabilita cada módulo para cada Servicio: COMGES, las tres leyes de Metas, Soporte, Chat IA, Manual de usuario y otros. Un instrumento deshabilitado en el catálogo global se muestra como **Off** y no se puede activar aquí hasta reactivarlo en **Instr. de evaluación**.

> **Doble control.** Si un usuario dice «no veo COMGES», revisa primero **Módulos por servicio** y luego **Instr. de evaluación**. La habilitación del instrumento en el catálogo es una condición previa.

## 7.4 Años, paneles públicos y configuración

### Años y catálogos

Las pantallas **Años**, **Ámbitos de indicadores**, **Unidades (metas)** y **Cortes** están en **Parametrización**. Las dos primeras se describen en el capítulo 6. Antes de crear un año o cambiar el año por defecto, confirma el calendario y la operación vigente.

### Paneles públicos

![Pantalla Paneles públicos: títulos, versión, tipo, estado de publicación, orden y acciones de curaduría.](../capturas/admin-paneles-publicos.png)

En **Parametrización → Paneles públicos** se administran los paneles curados que se publican en la portada pública:

- **Nuevo panel** crea uno.
- **Buscar por título o slug** filtra la tabla.
- **Compartir revisión** y **Ver** permiten revisar un borrador.
- **Editar** abre el editor del panel.
- **Contratos para agentes** y **Copiar inventario** entregan información de integración.

Un panel en estado **Borrador** no debe considerarse publicado hasta que el equipo confirme que está listo. Revisa los datos, los permisos y la fuente antes de publicar.

### Configuración general

![Pantalla de Configuración con las pestañas de apariencia, Servicio de Salud, módulos, deploy, notificaciones, sistema y servicios externos.](../capturas/admin-configuracion.png)

En **Configuración** se agrupan los ajustes de **Apariencia**, **Servicio de Salud**, **Módulos**, **Deploy**, **Notificaciones**, **Sistema** y **Servicios externos**. La primera pestaña permite, por ejemplo, editar el título y la descripción del administrador, la imagen de carga y el ícono lateral.

1. Entra a **Configuración**.
2. Elige la pestaña que corresponde.
3. Revisa el valor actual antes de cambiarlo.
4. Guarda con **Guardar configuración**.

No cambies notificaciones, servicios externos o parámetros del sistema sin conocer su efecto: son ajustes de toda la plataforma.

## 7.5 Soporte, mensajería y receptores

El Administrador ve toda la bandeja de **Soporte**: puede revisar tickets, cambiar estado, asignar responsables y administrar **receptores** y **GitHub issues** cuando el módulo está habilitado. La gestión de usuarios y receptores es de alcance global.

En **Mensajería** (accesible desde el botón del listado de Usuarios o en `/admin/mensajeria`) puede elegir todas las audiencias disponibles: **Todos los usuarios registrados**, **Todos los usuarios de un Servicio de Salud**, **Solo referentes de un Servicio de Salud** o **Uno o más usuarios concretos**. Los pasos de envío son los mismos del capítulo 5: calcular destinatarios, confirmar y encolar, y revisar el historial.

## 7.6 Herramientas avanzadas

En el menú **Herramientas** encontrarás:

| Herramienta | Uso | Precaución |
| --- | --- | --- |
| **Diseñador de Menús** | Edita los menús del panel | Puede cambiar la navegación de todos los usuarios |
| **Base de Datos** | Explora y administra tablas | Puede exponer o modificar datos; no es para uso habitual |
| **BREAD** | Administra CRUD de tablas | Cambia formularios, permisos y datos sensibles |
| **Compás** | Recursos, logs y comandos de la aplicación | Puede ejecutar comandos; solo para administración técnica |

Estas herramientas **no son necesarias para el uso diario**, ni siquiera para administrar usuarios o módulos. Úsalas solo si sabes exactamente qué hacen, con respaldo y coordinación con el equipo técnico.

## 7.7 Lista de verificación de administración

- [ ] Creé o edité el usuario con el rol y el Servicio correctos.
- [ ] Verifiqué el cambio con la persona afectada.
- [ ] Revisé el estado del instrumento y el módulo del Servicio.
- [ ] Si cambié una configuración, anoté el valor anterior y el motivo.
- [ ] No dejé un panel público en borrador si debía estar publicado.
- [ ] Si usé una herramienta avanzada, lo hice con respaldo.
- [ ] El cierre de sesión quedó correcto en los equipos compartidos.
