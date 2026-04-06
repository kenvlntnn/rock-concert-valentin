<?php
require 'dbconfig.php';

// Complexity: Fetching all concerts with their respective venue names via JOIN
$stmt = $pdo->query("SELECT c.*, v.venue_name FROM concerts c JOIN venues v ON c.venue_id = v.venue_id");
$results = $stmt->fetchAll();

echo "<pre>";
print_r($results);
echo "</pre>";
?>