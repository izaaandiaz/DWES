# [Tarea] 3. Puesta en marcha de PHP en tu máquina virtual

Instalación de una pila **LAMP** (Linux + Apache + MariaDB + PHP) en una máquina virtual
**Ubuntu Server 24.04 LTS** con **VirtualBox**.

## 1. Crear la máquina virtual

1. Descargar e instalar VirtualBox (https://www.virtualbox.org).
2. Descargar la ISO de Ubuntu Server 24.04 LTS (https://ubuntu.com/download/server).
3. VirtualBox → **Nueva**:
   - Nombre: `dwes-server` · Tipo: Linux · Versión: Ubuntu (64-bit)
   - Memoria: 2048 MB · CPU: 2 · Disco: VDI dinámico de 20 GB
4. **Red**: Configuración → Red → Adaptador 1 → **Adaptador puente** (la VM tendrá una IP
   de la red del aula).
   *Alternativa*: NAT + reenvío de puertos: anfitrión 8080 → invitado 80 y
   anfitrión 2222 → invitado 22.
5. Montar la ISO y arrancar.

## 2. Instalar Ubuntu Server

- Idioma, teclado español, red por DHCP.
- Usuario: `dwes` (con contraseña segura).
- Marcar **Install OpenSSH server**.
- Al terminar, reiniciar y quitar la ISO.
- Ver la IP: `ip a` (p. ej. `192.168.1.50`).

## 3. Conectarse por SSH desde el anfitrión

```bash
ssh dwes@192.168.1.50          # con adaptador puente
ssh -p 2222 dwes@localhost     # con NAT + reenvío
```

## 4. Instalar Apache, PHP y MariaDB

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2
sudo apt install -y php libapache2-mod-php php-mysql php-mbstring php-xml php-curl php-zip
sudo apt install -y mariadb-server
sudo mysql_secure_installation       # contraseña de root, quitar usuarios anónimos, etc.
sudo systemctl enable --now apache2 mariadb
php -v
```

## 5. Cortafuegos

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Apache'
sudo ufw enable
```

## 6. Comprobar PHP

```bash
echo "<?php phpinfo();" | sudo tee /var/www/html/info.php
```
Desde el navegador del anfitrión: `http://192.168.1.50/info.php`
(o `http://localhost:8080/info.php` con NAT).

## 7. Configuración para desarrollo

Editar `/etc/php/8.3/apache2/php.ini`:
```ini
display_errors = On
error_reporting = E_ALL
date.timezone = Europe/Madrid
```
`sudo systemctl restart apache2`

## 8. Trabajar con los archivos

- Dar permisos al usuario: `sudo chown -R dwes:www-data /var/www/html`
- Subir archivos con **SFTP** (FileZilla, WinSCP), con la extensión **Remote - SSH** de
  Visual Studio Code (editar directamente en la VM) o con `git clone` del repositorio DWES.

## 9. Usuario de base de datos para las aplicaciones

```sql
sudo mysql
CREATE DATABASE dwes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dwes'@'localhost' IDENTIFIED BY 'contraseña_segura';
GRANT ALL PRIVILEGES ON dwes.* TO 'dwes'@'localhost';
FLUSH PRIVILEGES;
```

## 10. Instantánea

Con todo funcionando, en VirtualBox: **Máquina → Tomar instantánea** ("LAMP instalado") para
poder volver a este estado.

> Borrar `info.php` al terminar las pruebas.
