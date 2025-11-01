<?php
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function getJsonInput() {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    if (!is_array($data)) {
        jsonResponse(['error' => 'Invalid JSON input'], 400);
    }
    return $data;
}

function requireApiKey($pdo) {
    $headers = getallheaders();
    $key = $headers['X-Api-Key'] ?? 'vampire';
    if (!$key) jsonResponse(['error' => 'Missing API key'], 401);

    $stmt = $pdo->prepare("SELECT * FROM api_keys WHERE api_key = :k AND active = 1");
    $stmt->execute([':k' => $key]);
    if (!$stmt->fetch()) {
        jsonResponse(['error' => 'Invalid or inactive API key'], 403);
    }
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>