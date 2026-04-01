<?php
require 'dbconfig.php';

// Select all records
$sql = "SELECT * FROM rock_concert_attendance";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rock Concert Attendance Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #dddddd;
        }
    </style>
</head>
<body>
    <h2>Rock Concert Attendance Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Attendee Name</th>
            <th>Age</th>
            <th>Ticket Type</th>
            <th>Concert Date</th>
            <th>Seat Section</th>
        </tr>

        <?php foreach ($records as $row): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['attendee_name']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['ticket_type']; ?></td>
            <td><?php echo $row['concert_date']; ?></td>
            <td><?php echo $row['seat_section']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>