<?php
require 'dbconfig.php';

// Update a record in the table
$sql = "UPDATE rock_concert_attendance 
SET ticket_type = :ticket_type, seat_section = :seat_section
WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':ticket_type' => 'Balcony',
    ':seat_section' => 'C',
    ':id' => 1
]);

echo "Record updated successfully.";
?>