<!--blood_stock.php  -->
<?php
include "db.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['save'])){
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];

    // check existing stock
    $check = $conn->query("SELECT * FROM blood_stock WHERE blood_group='$blood_group'");

    if($check->num_rows > 0){
        $conn->query("UPDATE blood_stock 
                      SET units = units + $units 
                      WHERE blood_group='$blood_group'");
    } else {
        $conn->query("INSERT INTO blood_stock(blood_group, units) 
                      VALUES('$blood_group', '$units')");
    }

    echo "<script>alert('Stock updated successfully!'); window.location='view_stock.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Blood Stock</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .box{
            width:400px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        h2{
            text-align:center;
            color:#d32f2f;
        }

        select,input,button{
            width:100%;
            padding:10px;
            margin-top:10px;
        }

        button{
            background:#d32f2f;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#b71c1c;
        }
    </style>
</head>
<body>

<div class="box">

    <h2>🩸 Add Blood Stock</h2>

    <form method="POST">

        <select name="blood_group" required>
            <option value="">Select Blood Group</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>AB+</option><option>AB-</option>
            <option>O+</option><option>O-</option>
        </select>

        <input type="number" name="units" placeholder="Units" required>

        <button type="submit" name="save">Save Stock</button>

    </form>

</div>

</body>
</html>