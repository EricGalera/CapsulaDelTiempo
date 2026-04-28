<?php
$servidor = '127.0.0.1';
$usuario = 'root';
$contrasena = '';
$baseDeDatos = 'capsula';
$puerto = 3306;

try {
    $conexion = new mysqli($servidor, $usuario, $contrasena, '', $puerto);
} catch (mysqli_sql_exception $e) {
    die('No se pudo conectar con MySQL. Revisa que MySQL este iniciado en XAMPP y que el puerto sea 3306.');
}

if ($conexion->connect_error) {
    die('Error de conexion: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8');

if (!$conexion->query("CREATE DATABASE IF NOT EXISTS `$baseDeDatos` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
    die('No se pudo crear la base de datos.');
}

if (!$conexion->select_db($baseDeDatos)) {
    die('No se pudo seleccionar la base de datos.');
}

if (
    !$conexion->query(
        "CREATE TABLE IF NOT EXISTS autores (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            apodo VARCHAR(80) NOT NULL UNIQUE,
            color_favorito VARCHAR(7) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    )
) {
    die('No se pudo crear la tabla autores.');
}

if (
    !$conexion->query(
        "CREATE TABLE IF NOT EXISTS capsulas (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            mensaje TEXT NOT NULL,
            fecha_creacion DATETIME NOT NULL,
            fecha_apertura DATE NOT NULL,
            id_autor INT(11) NOT NULL,
            KEY id_autor (id_autor),
            CONSTRAINT capsulas_ibfk_1 FOREIGN KEY (id_autor) REFERENCES autores(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    )
) {
    die('No se pudo crear la tabla capsulas.');
}
