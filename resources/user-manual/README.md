# Manual contextual de Centinela

Contenido en Markdown que alimenta la **Ayuda** del panel `/admin`. El drawer resuelve una ficha según la ruta actual y el índice `/admin/user-manual` lista las fichas publicadas.

## Estructura

- `index.yaml`: orden de las reglas de resolución (`route_exact`, `route_prefix`, `route_regex`, `path_prefix`; primera coincidencia gana).
- `pages/<id>.md`: una ficha por archivo.
- `public/css/centinela-user-manual.css`: presentación del drawer, del índice y de las fichas.

## Front matter

| Campo | Uso |
| --- | --- |
| `id` | Obligatorio; debe coincidir con el nombre del archivo sin `.md` |
| `title` | Título visible en el índice y en el drawer |
| `summary` | Frase corta para el índice |
| `status` | `published` o `draft`; solo `published` se muestra |
| `owner`, `updated_at` | Mantenimiento editorial; escribe `updated_at` entre comillas (`'AAAA-MM-DD'`) |
| `order` | Entero para ordenar el índice; menor primero |
| `listed` | `false` oculta del índice; por defecto es `true` |

`applies_to` y `toc` no se usan: no los agregues. El único ruteo es `index.yaml`.

## Escribir una ficha

Mantén la ficha en 250–450 palabras, con foco en una pantalla o familia de pantallas. Usa este orden:

1. **En esta pantalla** — qué es y qué se hace.
2. **Qué puedes hacer / Pasos clave** — acciones concretas.
3. **Según tu rol** — solo las diferencias que importan.
4. **Si no ves una acción** — año, Servicio, rol, etapa, asignación, fechas y módulo.
5. **Ver también** — enlaces a otras fichas o al [índice](/admin/user-manual).

Evita secretos, datos personales, capturas y instrucciones destructivas. La ayuda no es un control de acceso: si una persona tiene el módulo activo, puede leer cualquier ficha aunque no tenga permiso para la pantalla.

Los `##` se convierten en secciones con ícono mediante `UserManualContentDecorator`: escribe Markdown normal (encabezados, párrafos, listas, blockquotes y tablas), no HTML.

## Agregar o cambiar una ruta

1. Verifica el **nombre de ruta** real (`php artisan route:list --json`).
2. Agrega la regla en el lugar correcto de `index.yaml`; una regla exacta o un prefijo más específico debe ir antes del prefijo amplio.
3. Fija la precedencia con una prueba en `tests/Feature/UserManualResolverTest.php`.
4. Si la ficha usa tablas o enlaces, revisa cómo se ve en el drawer (560 px) y en la página completa.

Las reglas usan `route_exact` y `route_prefix`, más un `path_prefix` para `/admin/acerca-de` (cubre el redirect sin nombre de ruta). El controlador quita el prefijo de `APP_URL` antes de evaluar el path, por lo que también funciona en instalaciones bajo subdirectorio. `tests/Feature/UserManualCoverageTest.php` falla si una vista del panel queda sin ficha.

## Validación

- Las páginas sin `published` no aparecen en el índice, no se abren en `show` y, si son destino de una regla, el contexto cae en `general`.
- `general` (`listed: false`) es el respaldo.
- `php artisan test --filter=UserManual` cubre flag, resolución, publicación, autenticación e integridad del contenido.
- `tests/Fixtures/user-manual/admin-routes.json` es la instantánea de rutas GET/HEAD de `/admin` (excluye `/admin/user-manual`). Se regenera con `php artisan route:list --json`. `UserManualCoverageTest` también revisa las rutas registradas en el entorno de pruebas, pero los BREAD dinámicos de Voyager solo se cubren desde esa instantánea, que hay que actualizar cuando cambien.
