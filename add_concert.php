<?php
require 'dbconfig.php';

$data = [
    'band' => 'The Weeknd Revival Tour',
    'v_id' => 1,
    'price' => 99.99,
    'att' => 45000
];

$sql = "INSERT INTO concerts (band_name, venue_id, base_ticket_price, actual_attendance) 
        VALUES (:band, :v_id, :price, :att)";

$stmt = $pdo->prepare($sql);
if ($stmt->execute($data)) {
    echo "Complex Insert Successful! ID: " . $pdo->lastInsertId();
}
?>