<?php
require 'dbconfig.php';

// Delete a record from the table
$sql = "DELETE FROM rock_concert_attendance WHERE id = :id";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => 2
]);

echo "Record deleted successfully.";
?>