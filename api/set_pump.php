<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../config.php';

$response = [
    'success' => false,
    'error' => null,
];

try {
    // Accept application/json or form-encoded
    $input = [];
    $raw = file_get_contents('php://input');
    if (!empty($raw)) {
        $json = json_decode($raw, true);
        if (is_array($json)) {
            $input = $json;
        }
    }
    $status = null;
    if (isset($_POST['status'])) {
        $status = $_POST['status'];
    } elseif (isset($input['status'])) {
        $status = $input['status'];
    }

    if ($status === null || !in_array((int)$status, [0, 1], true)) {
        http_response_code(400);
        throw new Exception('Invalid or missing status (expected 0 or 1).');
    }

    $stmt = $Connector->prepare('UPDATE water_pump SET status = ? WHERE id = 1');
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $Connector->error);
    }
    $statusInt = (int)$status;
    $stmt->bind_param('i', $statusInt);
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    $stmt->close();

    $response['success'] = true;
} catch (Throwable $e) {
    if (http_response_code() === 200) {
        http_response_code(500);
    }
    $response['error'] = $e->getMessage();
}

echo json_encode($response);

