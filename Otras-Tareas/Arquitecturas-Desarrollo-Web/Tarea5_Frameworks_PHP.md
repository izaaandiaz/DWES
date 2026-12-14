# [Tarea 5] Frameworks para PHP

## Frameworks encontrados

| Framework | Tipo | Características |
|---|---|---|
| **Laravel** | Full-stack MVC | El más popular. Eloquent ORM, plantillas Blade, Artisan CLI, migraciones, colas, autenticación; documentación excelente y gran comunidad |
| **Symfony** | Full-stack MVC / componentes | Muy usado en empresas. Componentes reutilizables (Laravel y Drupal usan varios), Doctrine ORM, Twig |
| **CodeIgniter 4** | MVC ligero | Muy sencillo, rápido, poca configuración |
| **CakePHP** | MVC | Convención sobre configuración, generación de código (bake) |
| **Yii 2 / Yii 3** | MVC | Alto rendimiento, generador de código Gii |
| **Laminas** (antes Zend Framework) | Componentes / MVC | Orientado a empresa |
| **Slim** | Microframework | Ideal para APIs REST pequeñas |
| **Phalcon** | MVC (extensión en C) | Muy rápido |
| **API Platform** | Basado en Symfony | Creación de APIs REST/GraphQL |

## Framework elegido para el aula: **Laravel**

Motivos:

- Es el framework PHP **más demandado** en las ofertas de trabajo (junto con Symfony).
- Sigue el patrón **Modelo-Vista-Controlador**, que vemos en la unidad 5.
- **Documentación muy clara** y muchísimos recursos de aprendizaje (Laracasts, tutoriales en español).
- Herramientas que facilitan el aprendizaje: `artisan`, migraciones y *seeders* para la
  base de datos (unidad 6), Blade para las vistas, Eloquent para el acceso a datos.
- Se instala fácilmente con Composer o Laravel Herd/Sail.

Antes de usar Laravel conviene dominar PHP "puro" (variables, estructuras de control, POO,
sesiones, PDO) para entender lo que el framework hace por debajo.
