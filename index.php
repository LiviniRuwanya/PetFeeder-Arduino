<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <title>Water Pump Control</title>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-5">
        <h1 class="text-3xl font-bold text-center">Water Pump Control</h1>

        <?php
        require_once './config.php';

        // Initialize feedback message
        $feedback = '';

        // Update settings
        if (isset($_POST['update_settings'])) {
            $top_level = $_POST['top_level'] ?? null;
            $bottom_level = $_POST['bottom_level'] ?? null;
            $feeding_times = $_POST['feeding_time'] ?? [];

            // Check if water_pump table has a row with id = 1
            $result = $Connector->query("SELECT COUNT(*) FROM water_pump WHERE id = 1");
            $rowCount = $result->fetch_row()[0];

            if ($rowCount == 0) {
                // Insert a new row in water_pump table if it doesn't exist
                $stmt = $Connector->prepare("INSERT INTO water_pump (id) VALUES (1)");
                if ($stmt) {
                    $stmt->execute();
                    $stmt->close();
                } else {
                    $feedback = "Error preparing water_pump insert query: " . $Connector->error;
                }
            }

            // Update water pump settings
            $query = "UPDATE water_pump SET top_level = ?, bottom_level = ? WHERE id = 1";
            $stmt = $Connector->prepare($query);
            if ($stmt) {
                $stmt->bind_param("ii", $top_level, $bottom_level);
                if ($stmt->execute()) {
                    // Clear previous feeding times
                    $Connector->query("DELETE FROM feeding_times WHERE pump_id = 1");

                    // Insert new feeding times
                    foreach ($feeding_times as $feeding_time) {
                        if (!empty($feeding_time)) {
                            $stmt2 = $Connector->prepare("INSERT INTO feeding_times (pump_id, feeding_time) VALUES (1, ?)");
                            if ($stmt2) {
                                $stmt2->bind_param("s", $feeding_time);
                                if ($stmt2->execute()) {
                                    $stmt2->close();
                                } else {
                                    $feedback = "Error executing feeding time query: " . $stmt2->error;
                                }
                            } else {
                                $feedback = "Error preparing feeding time query: " . $Connector->error;
                            }
                        }
                    }

                    if (empty($feedback)) {
                        $feedback = "Settings updated successfully!";
                    }
                } else {
                    $feedback = "Error updating water pump settings: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $feedback = "Error preparing pump settings query: " . $Connector->error;
            }
        }

        // Control the pump
        if (isset($_POST['pump_on'])) {
            $stmt = $Connector->prepare("UPDATE water_pump SET status = 1 WHERE id = 1");
            if ($stmt) {
                if ($stmt->execute()) {
                    $feedback = "Pump turned on successfully!";
                } else {
                    $feedback = "Error turning on the pump: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $feedback = "Error preparing pump on statement: " . $Connector->error;
            }
        } elseif (isset($_POST['pump_off'])) {
            $stmt = $Connector->prepare("UPDATE water_pump SET status = 0 WHERE id = 1");
            if ($stmt) {
                if ($stmt->execute()) {
                    $feedback = "Pump turned off successfully!";
                } else {
                    $feedback = "Error turning off the pump: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $feedback = "Error preparing pump off statement: " . $Connector->error;
            }
        }

        // Fetch current settings
        $result = $Connector->query("SELECT * FROM water_pump WHERE id = 1");
        $settings = $result ? $result->fetch_assoc() : null;

        // Fetch existing feeding times
        $existingFeedingTimes = [];
        $timesResult = $Connector->query("SELECT feeding_time FROM feeding_times WHERE pump_id = 1 ORDER BY feeding_time");
        if ($timesResult) {
            while ($row = $timesResult->fetch_assoc()) {
                $existingFeedingTimes[] = $row['feeding_time'];
            }
        }
        ?>

        <?php if ($feedback): ?>
            <div class="bg-green-200 text-green-800 p-4 rounded mb-4">
                <?php echo $feedback; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 mt-5">
            <form method="post">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="top_level">Top Water Level:</label>
                    <input type="number" name="top_level" value="<?php echo isset($settings['top_level']) ? htmlspecialchars($settings['top_level']) : ''; ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="bottom_level">Bottom Water Level:</label>
                    <input type="number" name="bottom_level" value="<?php echo isset($settings['bottom_level']) ? htmlspecialchars($settings['bottom_level']) : ''; ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="feeding_time">Feeding Times:</label>
                    <div id="feeding-times-container">
                        <?php if (!empty($existingFeedingTimes)) { foreach ($existingFeedingTimes as $time) { ?>
                            <input type="time" name="feeding_time[]" value="<?php echo htmlspecialchars($time); ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline mb-2">
                        <?php } } else { ?>
                            <input type="time" name="feeding_time[]" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline mb-2">
                        <?php } ?>
                    </div>
                    <button type="button" id="add-feeding-time" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Another Feeding Time</button>
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit" name="update_settings" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Settings</button>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 mt-5">
            <h2 class="text-xl font-bold mb-4">Pump Control</h2>
            <form method="post">
                <button type="submit" name="pump_on" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Turn Pump On</button>
                <button type="submit" name="pump_off" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Turn Pump Off</button>
            </form>
        </div>
    </div>

    <script>
        // JavaScript to add more feeding time input fields
        document.getElementById('add-feeding-time').addEventListener('click', function() {
            const container = document.getElementById('feeding-times-container');
            const input = document.createElement('input');
            input.type = 'time';
            input.name = 'feeding_time[]';
            input.className = 'shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline mb-2';
            container.appendChild(input);
        });
    </script>
</body>
</html>
