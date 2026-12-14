# [Tarea] 1. Puesta en marcha de PHP

PHP se ejecuta en el servidor, así que para poner en marcha un entorno necesitamos:

- **Un servidor web** que reciba las peticiones HTTP (Apache o Nginx).
- **El intérprete de PHP** (módulo `mod_php` de Apache o PHP-FPM con Nginx). Para pruebas
  rápidas, el servidor integrado de PHP: `php -S localhost:8000`.
- **Un sistema gestor de bases de datos** (MySQL/MariaDB) si la aplicación guarda datos, y
  una herramienta para gestionarlo (phpMyAdmin, Adminer, DBeaver).
- **Un editor o IDE** (Visual Studio Code con Intelephense, PhpStorm…).
- **Un navegador web** como cliente para ver el resultado.
- Opcional: **Composer** (dependencias), **Xdebug** (depuración) y **Git**.

## En una máquina local

Se instala todo directamente en nuestro sistema operativo:

- **Opción 1 – Paquete todo-en-uno**: XAMPP (Windows/Linux/macOS), Laragon (Windows), MAMP
  (macOS) o Laravel Herd. Instalan Apache + PHP + MariaDB + phpMyAdmin de una vez.
- **Opción 2 – Instalación por separado**: instalar Apache, PHP y MySQL con el gestor de
  paquetes del sistema (`apt` en Ubuntu, `brew` en macOS, `winget`/`choco` en Windows).
- **Opción 3 – Solo el intérprete**: instalar PHP y usar el servidor integrado `php -S`.

Requisitos: permisos de administrador, puertos 80/443 (web) y 3306 (MySQL) libres, y saber
dónde está la carpeta raíz del servidor (`htdocs` en XAMPP, `/var/www/html` en Linux).

## En una máquina virtual

Se crea un servidor aislado dentro de nuestro equipo:

- **Un hipervisor**: VirtualBox, VMware Workstation Player, Hyper-V o UTM (Mac).
- **Una imagen ISO** del sistema operativo servidor (normalmente Ubuntu Server o Debian).
- **Recursos para la VM**: al menos 2 GB de RAM, 1-2 CPU y unos 20 GB de disco.
- **Red configurada**: adaptador puente o NAT con redirección de puertos (p. ej. 8080→80)
  para acceder desde el navegador del anfitrión.
- Dentro de la VM, la pila **LAMP**: Linux + Apache + MySQL/MariaDB + PHP.
- **Acceso remoto**: SSH (OpenSSH) para administrarla y SFTP/carpetas compartidas o Git
  para pasar los archivos.
- Alternativas más ligeras: **contenedores Docker** (imagen `php:8.3-apache` + `mariadb`)
  o Vagrant.

| | Máquina local | Máquina virtual |
|---|---|---|
| Instalación | Rápida | Más laboriosa |
| Recursos | Pocos | Más RAM/CPU/disco |
| Parecido a producción | Bajo | Alto (servidor Linux real) |
| Aislamiento | No | Sí, no ensucia el sistema anfitrión |
