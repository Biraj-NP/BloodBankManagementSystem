<!-- view_stock -->
<?php
include "db.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM blood_stock ORDER BY blood_group ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Stock</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .box{
            width:700px;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h2{
            text-align:center;
            color:#d32f2f;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#d32f2f;
            color:white;
            padding:10px;
        }

        td{
            text-align:center;
            padding:10px;
        }

        tr:nth-child(even){
            background:#f2f2f2;
        }
    </style>

</head>
<body>

<div class="box">

    <h2>🩸 Blood Stock</h2>

    <table border="1">

        <tr>
            <th>Blood Group</th>
            <th>Units Available</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['blood_group'] ?></td>
            <td><?= $row['units'] ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>