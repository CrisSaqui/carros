Sistema CRUD de Carros en laravel
📌Descripción:
Este proyecto es una aplicación web desarrollada con Laravel que permite la gestión de carros mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar).
El sistema facilita el registro, consulta, edición y eliminación de vehículos en una base de datos, ofreciendo una estructura organizada basada en el patrón MVC.

⚙️Características
-Registro de nuevos carros
-Listado dinámico de carros
-Edición de información
-Eliminación de registros
-Validación de formularios con Laravel
-Uso de rutas, controladores y vistas (MVC)
-Conexión a base de datos con Eloquent ORM

🛠️Tecnologías utilizadas
-Framework: Laravel
-Lenguaje: PHP
-Base de datos: MySQL
-Frontend: Blade, HTML, CSS
-Servidor: Apache (XAMPP / Laragon)

🗂️ Estructura del proyecto
/app
   /Http
      /Controllers
         CarroController.php
   /Models
      Carro.php

/resources
   /views
      /carros
         index.blade.php
         create.blade.php
         edit.blade.php

/routes
   web.php
🧩 Funcionalidades principales
➕ Crear

Permite registrar un nuevo carro con datos como:
-Marca
-Modelo
-Año
-Color
-Precio

📋 Leer
Muestra todos los carros registrados en una vista tipo tabla.

✏️ Actualizar
Permite modificar la información de un carro existente.

❌ Eliminar
Elimina un carro de la base de datos.
