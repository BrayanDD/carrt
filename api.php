<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Responder preflight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Conexión a BD
$mysqli = new mysqli(
    "bmtwen0q2s1hqg89lbv8-mysql.services.clever-cloud.com",
    "uw2lvljbpcd5pvn5",
    "fGSnX0mZvUYCN4EADsbH", 
    "bmtwen0q2s1hqg89lbv8"
);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión: ".$mysqli->connect_error]);
    exit;
}
$mysqli->set_charset("utf8mb4");

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    $codigo = $data['codigo'] ?? null;
    $barrio = $data['barrio'] ?? null;
    $nombre = $data['nombre'] ?? null;
    $m3     = isset($data['m3']) ? floatval($data['m3']) : null;

    if (!$codigo || !$barrio || !$nombre || $m3 === null) {
        http_response_code(422);
        echo json_encode(["error" => "Faltan campos: codigo, barrio, nombre, m3"]);
        exit;
    }

    $stmt = $mysqli->prepare("INSERT INTO registros (codigo, barrio, nombre, m3) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $codigo, $barrio, $nombre, $m3);

    if ($stmt->execute()) {
        echo json_encode(["status" => "ok", "id" => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error al guardar: ".$mysqli->error]);
    }
    $stmt->close();

} else if ($method === 'GET') {
    // Listar para comprobar
    $res = $mysqli->query("SELECT id, codigo, barrio, nombre, m3, created_at FROM registros ORDER BY id DESC LIMIT 100");
    $rows = [];
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);

} else {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
}

$mysqli->close();
