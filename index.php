<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Tour: Rock Concert Attendance</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background-color: #1a1a1a; color: #00ff00; padding: 30px; }
        hr { border: 1px solid #333; }
        pre { background: #000; color: #00ff00; border: 1px solid #00ff00; padding: 15px; overflow-x: auto; }
        table { border: 2px solid #00ff00; width: 100%; border-collapse: collapse; background: #000; }
        th, td { border: 1px solid #00ff00; padding: 10px; text-align: left; }
        th { background-color: #004400; }
    </style>
</head>
<body>

    <h3>Section: fetchAll() Result Set</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance");
    if ($stmt->execute()) {
        $allResults = $stmt->fetchAll();
        echo "<pre>";
        print_r($allResults); 
        echo "</pre>";
    }
    ?>

    <hr>

    <h3>Section: fetch() Result Set (Single Record)</h3>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance WHERE id = 1");
    if ($stmt->execute()) {
        $singleRow = $stmt->fetch(); 
        echo "<pre>";
        print_r($singleRow); 
        echo "</pre>";
    }
    ?>

    <hr>

    <h3>Section: Database Insertion Query</h3>
    <?php
    $insertQuery = "INSERT INTO concert_attendance (fan_name, band_name, venue_name, ticket_price, concert_date) 
                    VALUES (?, ?, ?, ?, ?)";
    $stmtInsert = $pdo->prepare($insertQuery);
    echo "<em>System: SQL code for insertion is compiled and active.</em>";
    ?>

    <hr>

    <h3>Section: Database Deletion Query</h3>
    <?php
    $deleteQuery = "DELETE FROM concert_attendance WHERE id = ?";
    $stmtDelete = $pdo->prepare($deleteQuery);
    echo "<em>System: SQL code for deletion is compiled and active.</em>";
    ?>

    <hr>

    <h3>Section: Database Update Query</h3>
    <?php
    $updateQuery = "UPDATE concert_attendance SET fan_name = ?, is_vip = ? WHERE id = ?";
    $stmtUpdate = $pdo->prepare($updateQuery);
    echo "<em>System: SQL code for update is compiled and active.</em>";
    ?>

    <hr>

    <h3>Rock Concert Attendance Records Table</h3>
    <table cellpadding="5">
        <thead>
            <tr>
                <th>Fan Name</th>
                <th>Band</th>
                <th>Venue</th>
                <th>Price</th>
                <th>VIP Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmtTable = $pdo->prepare("SELECT * FROM concert_attendance ORDER BY id ASC");
            $stmtTable->execute();
            $attendees = $stmtTable->fetchAll();

            foreach ($attendees as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['fan_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['band_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['venue_name']) . "</td>";
                echo "<td>$" . number_format($row['ticket_price'], 2) . "</td>";
                echo "<td>" . ($row['is_vip'] ? '<strong>YES</strong>' : 'No') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>