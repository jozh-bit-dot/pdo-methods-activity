<?php
require 'dbconfig.php';

// Select all records from the table
$sql = "SELECT * FROM rock_concert_attendance";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Fetch all records
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Show output using print_r() and <pre>
echo "<pre>";
print_r($records);
echo "</pre>";
?>