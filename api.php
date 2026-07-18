<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$action = $_GET['action'] ?? '';

try {
    if ($action === 'list') {
        $result = $conn->query('SELECT id, name, age, status FROM people ORDER BY id DESC');
        $people = $result->fetch_all(MYSQLI_ASSOC);
        respond(['success' => true, 'people' => $people]);
    }

    if ($action === 'add') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            respond(['success' => false, 'message' => 'Invalid request method.'], 405);
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        $name = trim((string)($payload['name'] ?? ''));
        $age = filter_var($payload['age'] ?? null, FILTER_VALIDATE_INT);

        if ($name === '' || mb_strlen($name) > 100) {
            respond(['success' => false, 'message' => 'Please enter a valid name.'], 422);
        }

        if ($age === false || $age < 1 || $age > 120) {
            respond(['success' => false, 'message' => 'Please enter a valid age between 1 and 120.'], 422);
        }

        $stmt = $conn->prepare('INSERT INTO people (name, age, status) VALUES (?, ?, 0)');
        $stmt->bind_param('si', $name, $age);
        $stmt->execute();

        $id = $conn->insert_id;
        respond([
            'success' => true,
            'message' => 'Record added successfully.',
            'person' => [
                'id' => $id,
                'name' => $name,
                'age' => $age,
                'status' => 0,
            ]
        ], 201);
    }

    if ($action === 'toggle') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            respond(['success' => false, 'message' => 'Invalid request method.'], 405);
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            respond(['success' => false, 'message' => 'Invalid record ID.'], 422);
        }

        $stmt = $conn->prepare('UPDATE people SET status = IF(status = 1, 0, 1) WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            respond(['success' => false, 'message' => 'Record not found.'], 404);
        }

        $stmt = $conn->prepare('SELECT status FROM people WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        respond([
            'success' => true,
            'message' => 'Status updated successfully.',
            'id' => $id,
            'status' => (int)$row['status']
        ]);
    }

    respond(['success' => false, 'message' => 'Unknown action.'], 400);
} catch (Throwable $e) {
    respond(['success' => false, 'message' => 'An unexpected server error occurred.'], 500);
}
