#!/usr/bin/env bash

echo "=== Iniciando provisionamiento del servidor Web ==="

# Actualizar paquetes
sudo apt-get update -y

# Instalar Apache, PHP y módulos necesarios
echo "Instalando Apache y PHP..."
sudo apt-get install -y apache2 php libapache2-mod-php php-pgsql php-cli

# Habilitar Apache al inicio
sudo systemctl enable apache2
sudo systemctl start apache2

# Copiar archivos del proyecto (carpeta compartida Vagrant)
echo "Copiando archivos del sitio web..."
sudo cp -r /vagrant/www/* /var/www/html/

# Dar permisos
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html

# Configurar Apache para usar index.html e index.php
sudo sed -i 's/DirectoryIndex.*/DirectoryIndex index.html index.php/' /etc/apache2/mods-enabled/dir.conf

# Reiniciar Apache
sudo systemctl restart apache2

echo "=== Provisionamiento del servidor Web completado ==="
echo "Accede al sitio web en: http://192.168.56.10"