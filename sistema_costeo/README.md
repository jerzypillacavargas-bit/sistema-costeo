# Sistema de Costeo v1.0 🏭

Sistema Web de Gestión de Costos y Producción diseñado para optimizar el control operativo y financiero de PYMES manufactureras. Desarrollado con una arquitectura MVC nativa para garantizar escalabilidad y rendimiento.

## 🚀 Características Principales

* **Dashboard Ejecutivo:** Visualización de KPIs financieros y estado de producción en tiempo real.
* **Control de Producción (Kanban):** Gestión visual de estados de órdenes (Inicialización, En Proceso, Terminado) mediante interfaz Drag & Drop.
* **Motor de Costos:** Cálculo automatizado de materiales + mano de obra con congelamiento de costos históricos (Snapshots).
* **Gestión de Inventario:** CRUD completo de materiales y productos con recetas (Bill of Materials).
* **API REST:** Microservicio JSON para consulta externa de catálogo de productos.
* **Seguridad:** Protección contra CSRF, XSS, SQL Injection y sistema de roles (Admin/Operario).

## 🛠️ Stack Tecnológico

* **Lenguaje:** PHP 8.2 (Sin frameworks, Patrón MVC puro).
* **Base de Datos:** MySQL / MariaDB (Motor InnoDB).
* **Frontend:** Bootstrap 5, JavaScript (Vanilla + Fetch API).
* **Control de Versiones:** Git & GitHub.

## 📦 Instalación y Despliegue

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/tu-usuario/sistema-costeo.git](https://github.com/tu-usuario/sistema-costeo.git)
    ```
2.  **Base de Datos:**
    * Crear una base de datos llamada `sistema_costeo` en phpMyAdmin.
    * Importar el script `database/schema.sql` (o el archivo .sql adjunto).
3.  **Configuración:**
    * Verificar credenciales de conexión en `app/Config/Database.php`.
4.  **Ejecución:**
    * Servidor local recomendado: XAMPP / Laragon.
    * Acceder vía navegador a: `http://localhost/sistema-costeo/public/`

## 🔑 Credenciales de Prueba

| Rol | Usuario | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin` | `12345` |
| **Operario** | `operario` | `12345` |

## ✒️ Autor

**Jerzy Andy Pillaca Vargas**
*Estudiante de Desarrollo de Sistemas de Información*
*I.E.S.T.P "Gilda Liliana Ballivián Rosado"*