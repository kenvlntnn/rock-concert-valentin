<?php
require 'dbconfig.php';

// Complex Query: Join + Calculation + Alias
$sql = "SELECT c.band_name, v.venue_name, c.actual_attendance, 
        (c.base_ticket_price * c.actual_attendance) AS gross_revenue,
        c.status
        FROM concerts c
        INNER JOIN venues v ON c.venue_id = v.venue_id
        ORDER BY gross_revenue DESC";

$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .concert-table { width: 100%; border-collapse: collapse; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .concert-table th { background: #1a1a1a; color: #f1c40f; padding: 15px; text-transform: uppercase; }
        .concert-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; }
        .sold-out { background: #e74c3c; color: white; }
        .scheduled { background: #2ecc71; color: white; }
    </style>
</head>
<body>

<table class="concert-table">
    <thead>
        <tr>
            <th>Headliner</th>
            <th>Location</th>
            <th>Tickets Sold</th>
            <th>Estimated Gross</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><strong><?= htmlspecialchars($row['band_name']) ?></strong></td>
            <td><?= htmlspecialchars($row['venue_name']) ?></td>
            <td><?= number_format($row['actual_attendance']) ?></td>
            <td>$<?= number_format($row['gross_revenue'], 2) ?></td>
            <td>
                <span class="status-badge <?= strtolower(str_replace(' ', '-', $row['status'])) ?>">
                    <?= $row['status'] ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>