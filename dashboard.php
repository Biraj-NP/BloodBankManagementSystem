<!-- Dashboard.php -->
<?php 
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Bank Dashboard</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f4f4;
        }

        .header{
            background:#d32f2f;
            color:white;
            padding:20px;
            text-align:center;
        }

        .container{
            width:80%;
            margin:30px auto;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.2);
        }

        .welcome{
            font-size:24px;
            margin-bottom:10px;
        }

        .menu{
            margin-top:20px;
        }

        .menu a{
            display:block;
            text-decoration:none;
            background:#d32f2f;
            color:white;
            padding:12px;
            margin:10px 0;
            border-radius:5px;
            text-align:center;
            font-size:18px;
            transition:0.3s;
        }

        .menu a:hover{
            background:#b71c1c;
            transform:scale(1.02);
        }

        .footer{
            text-align:center;
            margin-top:20px;
            color:gray;
        }

        .section-title{
            margin-top:15px;
            font-size:18px;
            color:#333;
        }

    </style>

</head>
<body>

<div class="header">
    <h1>Blood Bank Management System</h1>
</div>

<div class="container">

    <div class="card">

        <div class="welcome">
            Welcome, <?php echo $_SESSION['fullname']; ?>
        </div>

        <p>You have successfully logged in.</p>

        <hr style="margin:20px 0;">

        <h2>Management Menu</h2>

        <!-- 👨‍⚕️ DONOR -->
        <p class="section-title">👨‍⚕️ Donor Management</p>
        <div class="menu">
            <a href="donor.php">➕ Add Donor</a>
            <a href="view_donors.php">👁 View Donors</a>
        </div>

        <!-- 🩸 BLOOD STOCK (NEW ADDED) -->
        <p class="section-title">🩸 Blood Stock Management</p>
        <div class="menu">
            <a href="blood_stock.php">➕ Add Blood Stock</a>
            <a href="view_stock.php">📊 View Blood Stock</a>
        </div>

        <!-- 🩸 REQUESTS -->
        <p class="section-title">🩸 Blood Requests</p>
        <div class="menu">
            <a href="request.php">📝 Add Request</a>
            <a href="view_requests.php">📋 View Requests</a>
        </div>

        <!-- 💉 DONATIONS -->
        <p class="section-title">💉 Donation Management</p>
        <div class="menu">
            <a href="donation.php">➕ Add Donation</a>
            <a href="view_donations.php">📊 View Donations</a>
        </div>

        <!-- 🚪 SYSTEM -->
        <p class="section-title">🚪 System</p>
        <div class="menu">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </div>

    <div class="footer">
        <p>Blood Bank Management System</p>
    </div>

</div>

</body>
</html>