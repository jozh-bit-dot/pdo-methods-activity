<?php
require 'dbconfig.php';

// Insert a new record into the table
$sql = "INSERT INTO rock_concert_attendance 
(attendee_name, age, ticket_type, concert_date, seat_section)
VALUES (:attendee_name, :age, :ticket_type, :concert_date, :seat_section)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':attendee_name' => 'Lara Mendoza',
    ':age' => 23,
    ':ticket_type' => 'VIP',
    ':concert_date' => '2026-04-15',
    ':seat_section' => 'A'
]);

echo "Record inserted successfully.";
?>