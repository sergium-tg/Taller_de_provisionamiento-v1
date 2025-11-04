# Taller Vagrant + Provisionamiento con Shell


## Reto
- Completar `provision-db.sh` para instalar PostgreSQL.
- Crear una base de datos y tabla.
- Conectar la página PHP a la base de datos y mostrar datos.

# Taller Autoguiado: Vagrant con Provisionamiento mediante Shell

## Objetivo

[cite_start]Aprender a crear y configurar máquinas virtuales con Vagrant, utilizando provisionamiento con Shell scripts para instalar servicios y desplegar una aplicación web básica con conexión a una base de datos[cite: 173, 174, 175].


## Pasos

1. Clonar este repositorio.
2. Asegurarse que el directorio de la descarga quede con nombre "vagrant"
3. Ejecutar `vagrant up` para levantar las máquinas(en caso de fallar el arranque, sería recomendable arrancar las maquinas individualmente con "vagrant up web" y "vagrant up db").
4. Acceder a la máquina web en: http://192.168.56.10


## Verificación

1. Para acceder al proyecto vamos a la ip 192.168.56.50 (la maquina con nombre "web").
2. Se puede verificar que la maquina "db" responda con "ping 192.168.56.55"
3. Revisar que los link funcionen con los link:
http://192.168.56.50/info.php y http://192.168.56.50/database.php


## Acerca de la base de Datos

1. Los permisos de la BD son con las credenciales:
usuario: "invitado" y contraseña "invitado2000"


## Para finalizar
1. En una terminal con la ruta de /vagrant digitamos "vagrant halt" y la maquina se detedrá en unos breves minutos.