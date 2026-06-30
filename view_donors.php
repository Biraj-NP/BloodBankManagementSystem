<!-- view_donors.php -->
<?php
session_start();
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM donors");
?>

<!DOCTYPE html>
<html>
<head>
<title>Donors List</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:90%;
    margin:auto;
}

h2{
    text-align:center;
    color:#d32f2f;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    padding:10px;
    text-align:center;
    border:1px solid #ddd;
}

th{
    background:#d32f2f;
    color:white;
}
</style>
</head>

<body>

<div class="container">

<h2>Donors List</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Blood Group</th>
    <th>Phone</th>
    <th>Units Donated</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['donor_name']; ?></td>
    <td><?= $row['blood_group']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['units_donated']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>