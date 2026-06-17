<?php
include 'koneksi.php';

$res = $conn->query("SHOW TRIGGERS");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo "Trigger: " . $row['Trigger'] . "\n";
        echo "Event: " . $row['Event'] . "\n";
        echo "Table: " . $row['Table'] . "\n";
        echo "Statement: " . $row['Statement'] . "\n";
        echo "========================================\n";
    }
} else {
    echo "No triggers or error: " . $conn->error . "\n";
}
?>
