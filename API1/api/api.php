<?php
header("Content-Type: application/json");

require_once 'product.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=producten_api;charset=utf8",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connectie mislukt"]);
    exit;
}

$product = new Product($pdo);

switch ($method) {

    /* ===== READ ===== */
    case 'GET':
        http_response_code(200);
        echo json_encode($product->getAll());
        break;

    /* ===== CREATE ===== */
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['naam']) || empty($data['prijs'])) {
            http_response_code(400);
            echo json_encode(["error" => "Naam en prijs verplicht"]);
            exit;
        }

        try {
            $product->create($data['naam'], $data['prijs']);
            http_response_code(201);
            echo json_encode(["message" => "Product toegevoegd"]);
        } catch (PDOException $e) {
            http_response_code(400);
            echo json_encode(["error" => "Productnaam bestaat al"]);
        }
        break;

    /* ===== UPDATE ===== */
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['id']) || empty($data['naam']) || empty($data['prijs'])) {
            http_response_code(400);
            echo json_encode(["error" => "ID, naam en prijs verplicht"]);
            exit;
        }

        $rows = $product->update($data['id'], $data['naam'], $data['prijs']);

        if ($rows === 0) {
            http_response_code(404);
            echo json_encode(["error" => "Product niet gevonden"]);
        } else {
            http_response_code(200);
            echo json_encode(["message" => "Product aangepast"]);
        }
        break;

    /* ===== DELETE ===== */
    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['id'])) {
            http_response_code(400);
            echo json_encode(["error" => "ID verplicht"]);
            exit;
        }

        $rows = $product->delete($data['id']);

        if ($rows === 0) {
            http_response_code(404);
            echo json_encode(["error" => "Product niet gevonden"]);
        } else {
            http_response_code(204);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Methode niet toegestaan"]);
}
