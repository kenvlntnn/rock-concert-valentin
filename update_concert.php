<?php
require 'dbconfig.php';

// Complexity: Mass update with mathematical calculation
$sql = "UPDATE concerts 
        SET base_ticket_price = base_ticket_price * 1.10, 
            status = 'Sold Out' 
        WHERE actual_attendance >= 80000";

$stmt = $pdo->prepare($sql);
$stmt->execute();

echo "Records updated and prices adjusted: " . $stmt->rowCount();
?>