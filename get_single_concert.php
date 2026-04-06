<?php
require 'dbconfig.php';

$stmt = $pdo->prepare("SELECT band_name, actual_attendance FROM concerts WHERE actual_attendance > ?");
$stmt->execute([70000]);

echo "<pre>";
// Using a while loop to fetch individual rows
while ($row = $stmt->fetch()) {
    print_r($row);
}
echo "</pre>";
?>