<?php
// IMPORTANTE:
// No debe haber ningún espacio, salto de línea o texto antes de esta etiqueta <?php
// porque podría romper la respuesta JSON.

// Incluimos el archivo de configuración.
// Normalmente aquí se crea la conexión a la base de datos ($pdo)
include 'config.php';

// Indicamos que la respuesta será en formato JSON
header('Content-Type: application/json');

// Obtenemos el método HTTP usado en la petición:
// GET, POST, PUT o DELETE
$method = $_SERVER['REQUEST_METHOD'];

try {
    // Usamos un switch para manejar la lógica según el método HTTP
    switch ($method) {

        case 'GET':

            // OBTENER TAREAS

            // Si recibimos un ID por la URL (ej: task.php?id=5)
            if (isset($_GET['id'])) {

                // Guardamos el ID recibido
                $id = $_GET['id'];

                // Preparamos la consulta para evitar inyección SQL
                $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id = ?");

                // Ejecutamos la consulta pasando el ID
                $stmt->execute([$id]);

                // Obtenemos una sola tarea como array asociativo
                $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

                // Si la tarea existe, la devolvemos en JSON
                if ($tarea) {
                    echo json_encode($tarea);
                } else {
                    // Si no existe, enviamos error 404
                    http_response_code(404);
                    echo json_encode(['error' => 'Tarea no encontrada']);
                }
            }
            // Si NO hay ID, devolvemos todas las tareas (carga inicial)
            else {
                // Consultamos todas las tareas ordenadas por ID descendente
                $stmt = $pdo->query("SELECT * FROM tareas ORDER BY id DESC");

                // Devolvemos todas las tareas en formato JSON
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            }
            break;

        case 'POST':
            // 
            // CREAR NUEVA TAREA
            // 

            // Leemos el cuerpo de la petición (JSON)
            $data = json_decode(file_get_contents('php://input'), true);

            // Verificamos que title y description no estén vacíos
            if (!empty($data['title']) && !empty($data['description'])) {

                // Preparamos la consulta de inserción
                $stmt = $pdo->prepare(
                    "INSERT INTO tareas (title, description) VALUES (?, ?)"
                );

                // Ejecutamos la consulta con los datos recibidos
                $stmt->execute([
                    $data['title'],
                    $data['description']
                ]);

                // Respondemos con éxito y el ID generado
                echo json_encode([
                    'status' => 'success',
                    'id' => $pdo->lastInsertId()
                ]);
            } else {
                // Si faltan datos, devolvemos error 400
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos']);
            }
            break;

        case 'DELETE':
            // 
            // ELIMINAR TAREA
            // 

            // Verificamos que venga el ID por la URL
            if (isset($_GET['id'])) {

                $id = $_GET['id'];

                // Preparamos la consulta de eliminación
                $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = ?");

                // Ejecutamos la consulta
                $stmt->execute([$id]);

                // Respondemos confirmando la eliminación
                echo json_encode(['status' => 'deleted']);
            }
            break;

        case 'PUT':
            // 
            // ACTUALIZAR TAREA
            // 

            // Leemos el JSON que viene en el cuerpo de la petición
            $data = json_decode(file_get_contents('php://input'), true);

            // Verificamos que existan id, title y description
            if (isset($data['id'], $data['title'], $data['description'])) {

                // Preparamos la consulta de actualización
                $stmt = $pdo->prepare(
                    "UPDATE tareas SET title = ?, description = ? WHERE id = ?"
                );

                // Ejecutamos la consulta con los datos recibidos
                $stmt->execute([
                    $data['title'],
                    $data['description'],
                    $data['id']
                ]);

                // Respondemos con éxito
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Tarea actualizada'
                ]);
            } else {
                // Si faltan datos, devolvemos error 400
                http_response_code(400);
                echo json_encode([
                    'error' => 'Datos insuficientes para actualizar'
                ]);
            }
            break;
    }

} catch (Exception $e) {
    // 
    // MANEJO DE ERRORES DEL SERVIDOR
    // 

    // Si ocurre cualquier excepción, devolvemos error 500
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
 ?> 