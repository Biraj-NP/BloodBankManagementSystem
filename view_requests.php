<!-- view_request.php -->

<?php
session_start();
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM blood_requests");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #d32f2f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #d32f2f;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #ffe5e5;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Blood Request List</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['units_required']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>