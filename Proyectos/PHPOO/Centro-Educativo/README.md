# Proyectos / Centro-Educativo

Gestión de un centro educativo con PHP orientado a objetos, separando modelo, vistas y controlador.

```
Centro-Educativo/
├── index.php          # Controlador frontal (elige la vista según ?vista=)
├── datos.php          # Datos de prueba en memoria
├── Persona.php        # Modelo (campos del DNI)
├── Docente.php        # extends Persona
├── Estudiante.php     # extends Persona
├── Modulo.php
├── Grupo.php
├── CentroEducativo.php
└── vistas/            # Vistas (HTML + PHP mínimo)
```

Diagrama de clases:

```
Persona ◄── Estudiante
        ◄── Docente
CentroEducativo 1 ── * Docente
CentroEducativo 1 ── * Grupo 1 ── * Estudiante
                         Grupo 1 ── * Modulo * ── 0..1 Docente
```

Ejecutar: `php -S localhost:8000` y abrir http://localhost:8000
