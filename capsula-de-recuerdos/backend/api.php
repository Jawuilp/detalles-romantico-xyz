<?php
header('Content-Type: application/json');

require_once 'config.php';

// Conexión a la base de datos MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $conn->connect_error]);
    die();
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $result = $conn->query('SELECT * FROM memories ORDER BY timestamp DESC');
    $memories = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($memories);
}

if ($method === 'POST') {
    // Si se está subiendo una imagen, es un nuevo recuerdo
    if (isset($_FILES['image'])) {
        $target_dir = "uploads/";
        $filename = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
            $title = $_POST['title'];
            $note = $_POST['note'];
            $tags = $_POST['tags'];

            $stmt = $conn->prepare('INSERT INTO memories (filename, image_url, title, note, tags) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $filename, $image_url, $title, $note, $tags);
            
            if ($stmt->execute()) {
                $id = $stmt->insert_id;
                $result = $conn->query("SELECT * FROM memories WHERE id = $id");
                echo json_encode($result->fetch_assoc());
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Error al guardar en la base de datos: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Error al subir la imagen']);
        }
    } else { // Si no, es una actualización
        $data = json_decode(file_get_contents('php://input'), true);
        $filename = $data['filename'];
        $success = false;

        if (isset($data['note'])) {
            $stmt = $conn->prepare('UPDATE memories SET note = ? WHERE filename = ?');
            $stmt->bind_param('ss', $data['note'], $filename);
            $success = $stmt->execute();
            $stmt->close();
        } elseif (isset($data['title'])) {
            $stmt = $conn->prepare('UPDATE memories SET title = ? WHERE filename = ?');
            $stmt->bind_param('ss', $data['title'], $filename);
            $success = $stmt->execute();
            $stmt->close();
        } elseif (isset($data['tags'])) {
            $stmt = $conn->prepare('UPDATE memories SET tags = ? WHERE filename = ?');
            $stmt->bind_param('ss', $data['tags'], $filename);
            $success = $stmt->execute();
            $stmt->close();
        }

        if ($success) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Error al actualizar el recuerdo.']);
        }
    }
}

$conn->close();
?>
