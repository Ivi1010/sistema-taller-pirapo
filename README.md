Sistema Web del Taller de Confección Municipal de Pirapó

Prototipo de sistema web para la gestión administrativa del Taller de Confección Municipal de Pirapó (Paraguay). Centraliza en una base de datos la información de personas, cursos, mensualidades, inventario, compras, ventas, deudas y finanzas, que antes se llevaba en cuadernos y apuntes.

Proyecto de Grado — Licenciatura en Análisis de Sistemas Informáticos, Universidad Autónoma de Encarnación (UNAE). Línea de investigación: Innovación Tecnológica · Ingeniería de Software y Sistemas de Información.

Estado: prototipo funcional (no es una implementación institucional definitiva). 42 casos de prueba funcionales aprobados (100 %).

Contenido
Funcionalidades
Roles de acceso
Tecnologías
Requisitos previos
Instalación
Usuarios y contraseñas
Estructura del proyecto
Reglas de negocio principales
Base de datos
Pruebas
Control de versiones
Limitaciones y trabajo futuro
Autoría y licencia
Funcionalidades
Módulo	Qué permite hacer
Acceso y usuarios	Iniciar y cerrar sesión; crear y editar usuarios, asignarles un rol y activarlos o desactivarlos.
Personas	Registrar personas físicas (cédula) y jurídicas (RUC) con los roles Alumna, Cliente y/o Proveedor.
Cursos e inscripciones	Registrar cursos e inscribir alumnas, con estado de la inscripción.
Mensualidades	Registrar pagos de una o varias cuotas consecutivas (Gs. 10.000 por mes, de febrero a noviembre), anular pagos con motivo y detectar cuotas pendientes y vencidas automáticamente.
Inventario	Catálogos (categorías, unidades, marcas, colores y atributos), productos con variantes y presentaciones (con factor de conversión y precio), existencias y movimientos de entrada y salida.
Compras	Registrar compras a proveedores con detalle y pago inicial, pagar el saldo posteriormente y generar las entradas de inventario.
Ventas	Registrar ventas con control de stock y descuento por volumen; las ventas no pagadas generan una cuenta por cobrar.
Cuentas por cobrar	Registrar cobros parciales o totales y actualizar el saldo y el estado de la venta.
Finanzas	Aportes municipales, gastos con cargo a los aportes y panel con caja, ingresos, egresos, deudas con proveedores y gráficos.
Reportes	Reportes de personas, mensualidades, inventario, compras y ventas, con filtros e impresión.
Roles de acceso

El sistema lo opera únicamente el personal del taller. Las alumnas, clientes y proveedores son registros de datos y no inician sesión.

Rol de acceso	Módulos habilitados
Administrador	Todos, incluida la gestión de usuarios.
Encargada de Alumnas	Personas, cursos, inscripciones, mensualidades y reportes académicos.
Encargada de Ventas	Personas (clientes), consulta de productos y existencias, ventas, cuentas por cobrar y reportes de ventas e inventario.

El control se aplica en el servidor con el filtro RoleFilter (app/Filters/RoleFilter.php), asociado a los grupos de rutas en app/Config/Routes.php. Sin sesión, o con un rol no permitido, la persona es redirigida al inicio de sesión o al inicio con un mensaje.

Los nombres de los roles en la tabla rol_acceso deben ser exactamente: Administrador, Encargada de Alumnas y Encargada de Ventas.

Tecnologías
Uso	Tecnología
Lenguaje de backend	PHP 8.2
Framework	CodeIgniter 4.7.4 (patrón MVC)
Base de datos	MariaDB / MySQL (InnoDB, utf8mb4)
Frontend	HTML5, CSS3, JavaScript
Diseño e iconos	Bootstrap 5.3.3 y Bootstrap Icons 1.11.3
Gráficos	Chart.js 4.4.3
Entorno local	XAMPP (Apache + MariaDB) o php spark serve
Dependencias	Composer
Control de versiones	Git y GitHub
Requisitos previos
PHP 8.2 o superior con las extensiones intl, mbstring, mysqlnd y curl.
Composer.
MariaDB 10.x o MySQL 8 (incluidos en XAMPP).
Git.
Instalación
bash
# 1. Clonar el repositorio
git clone https://github.com/Ivi1010/sistema-taller-pirapo.git
cd sistema-taller-pirapo

# 2. Instalar las dependencias de PHP
composer install

# 3. Crear el archivo de configuración local a partir de la plantilla
cp env .env            # en Windows: copy env .env

Edite .env con los datos de su entorno (este archivo no se sube al repositorio):

ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = taller_confeccion_pirapo
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
bash
# 4. Crear la base de datos e importar el script (31 tablas y datos iniciales)
mysql -u root -p -e "CREATE DATABASE taller_confeccion_pirapo CHARACTER SET utf8mb4;"
mysql -u root -p taller_confeccion_pirapo < database.sql

# 5. Iniciar el servidor de desarrollo
php spark serve --port 8080

Abra http://localhost:8080/ en el navegador. Con XAMPP, copie el proyecto en htdocs, inicie Apache y MariaDB, importe database.sql desde phpMyAdmin y use la URL correspondiente en app.baseURL.

Usuarios y contraseñas

El script database.sql crea cuentas iniciales de ejemplo. Las contraseñas no se publican en este repositorio y se guardan cifradas (hash bcrypt). Para asignar o restablecer una contraseña:

bash
php -r "echo password_hash('NuevaClave123', PASSWORD_DEFAULT);"
sql
UPDATE usuario SET contrasena = '<hash generado>' WHERE nombre_usuario = 'encargada';

Cambie las contraseñas iniciales antes de cualquier uso fuera del entorno de desarrollo.

Estructura del proyecto
text
sistema-taller-pirapo/
├── app/
│   ├── Config/        Rutas (Routes.php), filtros, base de datos y configuración general
│   ├── Controllers/   21 controladores (Login, Personas, Mensualidades, ProductoController,
│   │                  CompraController, VentaController, FinanzasController, ReporteController,
│   │                  UsuarioController, ...)
│   ├── Filters/       RoleFilter.php  → control de acceso por sesión y rol
│   ├── Libraries/     InventarioService.php  → cálculo de existencias en unidad base
│   ├── Models/        Modelos de acceso a las tablas (PersonaModel, VentaModel, ...)
│   └── Views/         Plantillas por módulo (inventario, finanzas, mensualidades, personas,
│                      reportes, usuarios, cursos) y layouts comunes
├── public/
│   ├── assets/css/    estilos.css, inventario.css, transacciones.css
│   ├── assets/js/     app.js, graficos.js, modulos.js, producto-form.js
│   └── index.php      punto de entrada
├── database.sql       Script de la base de datos (31 tablas)
├── arquitectura.md    Descripción de la arquitectura
├── composer.json / composer.lock
└── env                Plantilla de configuración (copiar a .env)

Arquitectura: aplicación web monolítica cliente-servidor con patrón MVC. Los controladores validan y coordinan, los modelos acceden a la base de datos y las vistas presentan la información. Más detalle en arquitectura.md.

Reglas de negocio principales
Roles de personas: toda persona tiene al menos un rol (Alumna, Cliente o Proveedor); las compras solo se registran a proveedores.
Mensualidades: Gs. 10.000 por mes, período lectivo de febrero a noviembre, vencimiento el día 10; anular un pago exige un motivo.
Existencias: stock = entradas − salidas, en la unidad base de cada variante; no se permiten ventas por encima del stock.
Compras y cobros: ningún pago puede superar el saldo pendiente.
Cuentas por cobrar: toda venta no pagada completamente genera una cuenta con saldo; la venta pasa a Parcial o Pagado según los cobros.
Descuento por volumen: por categoría configurable (por defecto, Telas: desde 500 cm se aplica 10 %).
Caja: ingresos (mensualidades, ventas pagadas, cobros de deudas y aportes) menos egresos (pagos a proveedores y gastos).
Gastos: no pueden superar el saldo disponible del aporte municipal al que se imputan.
Integridad: no se elimina una persona con registros asociados.
Base de datos

Base taller_confeccion_pirapo con 31 tablas InnoDB y claves foráneas, agrupadas en:

Acceso y personas: rol_acceso, usuario, persona, rol, persona_rol.
Académico: curso, inscripcion, mensualidad, pago_mensualidad.
Inventario: categoria_producto, unidad_medida, marca, color, atributo_producto, categoria_atributo, producto, producto_variante, producto_atributo_valor, variante_atributo_valor, presentacion_producto, movimiento_inventario, regla_descuento.
Compras, ventas y finanzas: compra, detalle_compra, pago_compra, venta, detalle_venta, cuenta_cobrar, pago_cuenta, aporte_municipal, gasto.

El modelo entidad-relación y el diccionario de datos completo están en el informe del proyecto de grado.

Pruebas

Se ejecutaron 42 casos de prueba funcionales (autenticación y roles, personas, mensualidades, inventario, compras, ventas, cuentas por cobrar, finanzas y reportes) con 100 % de aprobación, sobre una base de datos de pruebas aislada. Resultados de calidad (ISO/IEC 25010): carga de página de 1,39 s en el navegador y respuestas del servidor inferiores a 100 ms en las páginas principales.

Para verificar la sintaxis de todo el código PHP:

bash
find app public -name "*.php" -exec php -l {} \; | grep -v "No syntax errors"
Control de versiones

Modelo de ramas: main (versión estable), develop (integración), feature/* (funcionalidades) y hotfix/* (correcciones urgentes). Los mensajes de commit usan los prefijos feat, fix, docs y test, y las versiones siguen el Versionado Semántico (MAYOR.MENOR.PARCHE).

Limitaciones y trabajo futuro
Es un prototipo; no hay integración con sistemas de la Municipalidad, medios de pago ni facturación electrónica.
Seguridad básica: contraseñas cifradas, protección CSRF, sesión regenerada y control por rol. Pendiente: límite de intentos fallidos de inicio de sesión.
Trabajo futuro: comprobantes imprimibles, reportes exportables a PDF/Excel, notificaciones de cuotas vencidas, pruebas automatizadas con PHPUnit e integración continua.
