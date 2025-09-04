<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

$response = [
    'success' => false,
    'data' => null,
    'error' => null,
];

try {
    // Get pump settings
    $pumpQuery = $Connector->query("SELECT id, top_level, bottom_level, status FROM water_pump WHERE id = 1");
    if (!$pumpQuery) {
        throw new Exception('Failed to fetch pump settings: ' . $Connector->error);
    }
    $pump = $pumpQuery->fetch_assoc();

    // Get feeding times
    $feedingTimes = [];
    $timesQuery = $Connector->query("SELECT feeding_time FROM feeding_times WHERE pump_id = 1 ORDER BY feeding_time");
    if ($timesQuery) {
        while ($row = $timesQuery->fetch_assoc()) {
            $feedingTimes[] = $row['feeding_time'];
        }
    }

    $response['success'] = true;
    $response['data'] = [
        'pump' => $pump,
        'feeding_times' => $feedingTimes,
    ];
} catch (Throwable $e) {
    http_response_code(500);
    $response['error'] = $e->getMessage();
}

echo json_encode($response);

