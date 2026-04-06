<?php
require 'dbconfig.php';

$venue_name = 'Sofi Stadium';

// Subquery complexity: Delete concerts in a specific venue by name
$sql = "DELETE FROM concerts 
        WHERE actual_attendance = 0 
        AND venue_id = (SELECT venue_id FROM venues WHERE venue_name = ? LIMIT 1)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$venue_name]);

echo "Rows deleted: " . $stmt->rowCount();
?>