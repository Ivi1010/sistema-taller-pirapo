Arquitectura del Sistema Web del Taller de Confección Municipal de Pirapó
1. Descripción general

Aplicación web monolítica con esquema cliente-servidor y patrón Modelo-Vista-Controlador (MVC), desarrollada con CodeIgniter 4.7.4 (PHP 8.2) y MariaDB. El navegador (cliente) envía solicitudes HTTP; la aplicación las filtra, ejecuta la lógica, consulta la base de datos y devuelve la respuesta.

Se eligió un monolito porque el prototipo es individual y sus módulos están fuertemente relacionados (por ejemplo, una venta afecta el inventario, la cuenta por cobrar y las finanzas). No se usaron microservicios para evitar complejidad de configuración, comunicación y mantenimiento.

2. Capas
text
Navegador (HTML, CSS, JavaScript, Bootstrap, Chart.js)
        │ HTTP
        ▼
Filtros ── CSRF (token en formularios) · RoleFilter (sesión, cuenta activa y rol)
        ▼
Controladores (app/Controllers) ── validan datos y coordinan la operación
        ├── Librería InventarioService (existencias en unidad base)
        ▼
Modelos (app/Models) ── acceso a las tablas
        ▼
MariaDB  taller_confeccion_pirapo  (31 tablas InnoDB, claves foráneas, transacciones)
Capa	Carpeta	Responsabilidad
Vista	app/Views	Plantillas por módulo y layouts (menú según el rol, alertas).
Controlador	app/Controllers	Reciben solicitudes, validan, ejecutan transacciones y eligen la respuesta.
Modelo	app/Models	Consultas y operaciones sobre cada tabla.
Filtro	app/Filters/RoleFilter.php	Bloquea rutas sin sesión, con cuenta inactiva o con rol no permitido.
Servicio	app/Libraries/InventarioService.php	Calcula el stock disponible (entradas − salidas) por variante.
Configuración	app/Config	Rutas (agrupadas por rol), filtros y base de datos.
3. Módulos

Acceso y usuarios · Personas · Cursos e inscripciones · Mensualidades · Inventario (catálogos, productos, variantes, presentaciones, movimientos) · Compras · Ventas · Cuentas por cobrar · Finanzas (aportes, gastos y panel) · Reportes.

4. Control de acceso por rol

Las rutas se agrupan en app/Config/Routes.php y cada grupo declara los roles permitidos:

Rol	Acceso
Administrador	Todos los módulos y la gestión de usuarios.
Encargada de Alumnas	Personas, cursos, inscripciones, mensualidades y reportes académicos.
Encargada de Ventas	Personas (clientes), consulta de productos, ventas, cuentas por cobrar y reportes de ventas e inventario.
5. Decisiones de diseño relevantes
Cantidades en unidad base: cada presentación tiene un factor de conversión (por ejemplo, 1 metro = 100 cm) y todos los movimientos se guardan en la unidad base del producto.
Operaciones atómicas: compras, ventas y cobros se ejecutan en transacciones; si algo falla no quedan registros parciales.
Seguridad: contraseñas con hash bcrypt, token CSRF, regeneración de la sesión al iniciar sesión y credenciales fuera del repositorio (.env).
Regla de descuento por volumen: tabla regla_descuento configurable por categoría.
6. Despliegue

Ambiente local de desarrollo: Apache + PHP (XAMPP) o php spark serve, y MariaDB. Para producción se propone hosting con PHP 8.2, MariaDB, HTTPS, CI_ENVIRONMENT = production, un usuario de base de datos con permisos limitados y respaldos periódicos con mysqldump.
