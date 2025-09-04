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

    $foodLevel = $_POST['food_level'] ?? ($input['food_level'] ?? null);
    $waterLevel = $_POST['water_level'] ?? ($input['water_level'] ?? null);
    $outsideLevel = $_POST['outside_level'] ?? ($input['outside_level'] ?? null);

    if ($foodLevel === null || $waterLevel === null || $outsideLevel === null) {
        http_response_code(400);
        throw new Exception('Missing required fields: food_level, water_level, outside_level');
    }

    $foodLevel = (int)$foodLevel;
    $waterLevel = (int)$waterLevel;
    $outsideLevel = (int)$outsideLevel;

    $stmt = $Connector->prepare('INSERT INTO device_status (food_level, water_level, outside_level) VALUES (?, ?, ?)');
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $Connector->error);
    }
    $stmt->bind_param('iii', $foodLevel, $waterLevel, $outsideLevel);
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

