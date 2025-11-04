# Actualizacion de paquetes
sudo apt-get update -y

# Instalacion PostgreSQL
sudo apt-get install -y postgresql postgresql-contrib

# Inicializacion y habilitacion PostgreSQL
sudo systemctl start postgresql
sudo systemctl enable postgresql

# Configuracion PostgreSQL para aceptar conexiones desde la red
sudo sed -i "s/#listen_addresses = 'localhost'/listen_addresses = '*'/g" /etc/postgresql/*/main/postgresql.conf

# Permitir conexiones desde la red 192.168.56.0/24
echo "host    all    all    192.168.56.0/24    md5" | sudo tee -a /etc/postgresql/*/main/pg_hba.conf

# Creacion usuario y base de datos
sudo -u postgres psql <<EOF
CREATE USER invitado WITH PASSWORD 'invitado2000';
CREATE DATABASE vagrant_db;
GRANT ALL PRIVILEGES ON DATABASE vagrant_db TO invitado;

\c vagrant_db

CREATE TABLE cursos (
    id INT PRIMARY KEY,
    nombre VARCHAR(100),
    meses INT
);

INSERT INTO cursos (id, nombre, meses) VALUES 
    (1101, 'Programacion orientada a Objetos', 6),
    (3201, 'Matematica discreta', 4),
    (1202, 'Python Avanzado 1', 6),
    (2400, 'Sistemas Operativos', 9),
    (1255, 'Desarrollo Personal', 2);

GRANT ALL PRIVILEGES ON TABLE cursos TO invitado;
EOF

# Reinicio de PostgreSQL
sudo systemctl restart postgresql