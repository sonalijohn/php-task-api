<?php

require_once __DIR__ . '/../src/Task.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts  = explode('/', trim($uri, '/'));
// parts: [api, tasks, {id?}]
$id     = isset($parts[2]) && is_numeric($parts[2]) ? (int)$parts[2] : null;

$task = new Task();

function respond(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function body(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

// Route: GET /api/tasks
if ($method === 'GET' && !$id) {
    respond(['data' => $task->getAll(), 'count' => count($task->getAll())]);
}

// Route: GET /api/tasks/{id}
if ($method === 'GET' && $id) {
    $result = $task->getById($id);
    $result ? respond(['data' => $result]) : respond(['error' => 'Task not found.'], 404);
}

// Route: POST /api/tasks
if ($method === 'POST') {
    $data = body();
    if (empty($data['title'])) {
        respond(['error' => 'title is required.'], 422);
    }
    respond(['data' => $task->create($data), 'message' => 'Task created.'], 201);
}

// Route: PUT /api/tasks/{id}
if ($method === 'PUT' && $id) {
    $result = $task->update($id, body());
    $result ? respond(['data' => $result, 'message' => 'Task updated.'])
            : respond(['error' => 'Task not found.'], 404);
}

// Route: DELETE /api/tasks/{id}
if ($method === 'DELETE' && $id) {
    $task->delete($id) ? respond(['message' => 'Task deleted.'])
                       : respond(['error' => 'Task not found.'], 404);
}

respond(['error' => 'Route not found.'], 404);
