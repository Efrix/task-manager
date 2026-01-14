<?php
// =======================================
// CONFIGURACIÓN DE LA BASE DE DATOS
// =======================================

// Servidor donde se encuentra MySQL
$host = "localhost";

// Usuario de la base de datos
$user = "root";

// Contraseña del usuario (vacía en entornos locales)
$pass = "";

// Nombre de la base de datos
$db = "gestor_tareas";

try {
    // Creamos la conexión PDO a MySQL
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    // Indicamos que PDO lance excepciones cuando ocurra un error
    // Esto permite capturar errores con try/catch
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $e) {
    // Si ocurre un error de conexión, se muestra el mensaje
    // En producción NO se recomienda mostrar el error directamente
    echo "Error de conexión: " . $e->getMessage();
}
