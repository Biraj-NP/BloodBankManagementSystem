<!-- view_donation.php -->
<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT d.id, d.donation_date, d.units_donated, d.remarks,
               donors.donor_name AS fullname
        FROM donations d
        JOIN donors ON d.donor_id = donors.id
        ORDER BY d.donation_date DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Donations</title>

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
    </style>
</head>

<body>

<div class="container">

    <h2>📊 Donation History</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Donor Name</th>
            <th>Donation Date</th>
            <th>Units Donated</th>
            <th>Remarks</th>
        </tr>

        <?php if ($result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['fullname'] ?></td>
                    <td><?= $row['donation_date'] ?></td>
                    <td><?= $row['units_donated'] ?></td>
                    <td><?= $row['remarks'] ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5">No donation records found</td>
            </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>