<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once __DIR__ . "/../config.php";

function sendJson($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_PRETTY_PRINT);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $stmt = $pdo->query("SELECT id, title, message, posted_by, created_at FROM notices ORDER BY id DESC");
    sendJson(200, ["success" => true, "data" => $stmt->fetchAll()]);
}

if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) sendJson(400, ["success" => false, "message" => "A valid JSON body is required."]);
    $title = trim($input["title"] ?? "");
    $message = trim($input["message"] ?? "");
    $postedBy = trim($input["posted_by"] ?? "");
    if ($title === "" || $message === "" || $postedBy === "") {
        sendJson(422, ["success" => false, "message" => "title, message and posted_by are required."]);
    }
    $stmt = $pdo->prepare("INSERT INTO notices (title, message, posted_by) VALUES (?, ?, ?)");
    $stmt->execute([$title, $message, $postedBy]);
    sendJson(201, ["success" => true, "message" => "Notice created.", "data" => [
        "id" => (int)$pdo->lastInsertId(), "title" => $title, "message" => $message, "posted_by" => $postedBy
    ]]);
}

if ($method === "PUT") {
    parse_str($_SERVER["QUERY_STRING"] ?? "", $query);
    $id = filter_var($query["id"] ?? null, FILTER_VALIDATE_INT);
    if (!$id) sendJson(400, ["success" => false, "message" => "A valid notice id is required in the URL."]);
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) sendJson(400, ["success" => false, "message" => "A valid JSON body is required."]);
    $title = trim($input["title"] ?? "");
    $message = trim($input["message"] ?? "");
    $postedBy = trim($input["posted_by"] ?? "");
    if ($title === "" || $message === "" || $postedBy === "") sendJson(422, ["success" => false, "message" => "All fields are required."]);
    $stmt = $pdo->prepare("UPDATE notices SET title=?, message=?, posted_by=? WHERE id=?");
    $stmt->execute([$title, $message, $postedBy, $id]);
    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare("SELECT id FROM notices WHERE id=?");
        $check->execute([$id]);
        if (!$check->fetch()) sendJson(404, ["success" => false, "message" => "Notice not found."]);
    }
    sendJson(200, ["success" => true, "message" => "Notice updated."]);
}

if ($method === "DELETE") {
    $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
    if (!$id) sendJson(400, ["success" => false, "message" => "A valid notice id is required."]);
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id=?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) sendJson(404, ["success" => false, "message" => "Notice not found."]);
    sendJson(200, ["success" => true, "message" => "Notice deleted."]);
}

header("Allow: GET, POST, PUT, DELETE, OPTIONS");
sendJson(405, ["success" => false, "message" => "Method not allowed."]);
