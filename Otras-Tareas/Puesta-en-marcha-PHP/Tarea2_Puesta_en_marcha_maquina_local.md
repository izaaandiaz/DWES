# [Tarea] 2. Puesta en marcha de PHP en tu máquina local

Documentación de la instalación de un entorno PHP en mi equipo con **XAMPP** (Windows) y,
como alternativa, en **Ubuntu** con paquetes.

## A) Windows con XAMPP

1. **Descarga**: entrar en https://www.apachefriends.org y descargar XAMPP para Windows con
   PHP 8.x.
2. **Instalación**: ejecutar el instalador como administrador. Marcar los componentes
   *Apache*, *MySQL*, *PHP* y *phpMyAdmin*. Instalar en `C:\xampp` (evitar `Program Files`
   por los permisos del UAC).
3. **Arrancar servicios**: abrir *XAMPP Control Panel* y pulsar **Start** en Apache y MySQL.
   Si el puerto 80 está ocupado (Skype, IIS…), cambiar `Listen 80` por `Listen 8080` en
   `httpd.conf`.
4. **Comprobar**: abrir `http://localhost` en el navegador; debe aparecer el panel de XAMPP.
5. **Primera página PHP**: crear `C:\xampp\htdocs\dwes\info.php` con:
   ```php
   <?php
   phpinfo();
   ```
   y abrir `http://localhost/dwes/info.php`. Debe aparecer la tabla de configuración de PHP.
6. **PHP en la terminal**: añadir `C:\xampp\php` a la variable de entorno `PATH` y comprobar
   con `php -v`.
7. **Configurar php.ini** (`C:\xampp\php\php.ini`) para desarrollo:
   ```ini
   display_errors = On
   error_reporting = E_ALL
   date.timezone = Europe/Madrid
   ```
   y reiniciar Apache.
8. **Base de datos**: entrar en `http://localhost/phpmyadmin` y crear una base de datos de
   prueba.
9. **Editor**: instalar Visual Studio Code con la extensión *PHP Intelephense* y abrir la
   carpeta `htdocs/dwes`.

## B) Ubuntu / Linux Mint con paquetes

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-mysql php-mbstring php-xml mariadb-server
sudo systemctl enable --now apache2 mariadb
php -v                                  # comprobar versión
echo "<?php phpinfo();" | sudo tee /var/www/html/info.php
# abrir http://localhost/info.php
sudo chown -R $USER:www-data /var/www/html   # poder editar sin sudo
```

## C) Rápido: servidor integrado de PHP

```bash
cd carpeta-del-proyecto
php -S localhost:8000
# abrir http://localhost:8000
```

## Comprobación final

- `http://localhost/dwes/info.php` muestra `phpinfo()`.
- `php -v` en la terminal muestra la versión 8.x.
- phpMyAdmin accesible.

> Por seguridad, borrar `info.php` al terminar las pruebas: muestra información sensible
> del servidor.
