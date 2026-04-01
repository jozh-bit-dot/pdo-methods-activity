<?php
require 'dbconfig.php';

// Select one record only
$sql = "SELECT * FROM rock_concert_attendance WHERE id = 1";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Fetch one record
$record = $stmt->fetch(PDO::FETCH_ASSOC);

// Show output using print_r() and <pre>
echo "<pre>";
print_r($record);
echo "</pre>";
?>