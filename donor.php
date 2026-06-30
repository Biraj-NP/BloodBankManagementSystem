<!-- donor.php -->
<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $blood = mysqli_real_escape_string($conn, $_POST['blood']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $units = mysqli_real_escape_string($conn, $_POST['units']);

    $sql = "INSERT INTO donors
            (donor_name, gender, blood_group, phone, address, units_donated)
            VALUES
            ('$name', '$gender', '$blood', '$phone', '$address', '$units')";

    if (mysqli_query($conn, $sql)) {
        $showSuccess = true;
    } else {
        echo "<script>
                alert('Error: " . addslashes(mysqli_error($conn)) . "');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Donor</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #d32f2f;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #d32f2f;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #b71c1c;
        }

        #successMessage {
            display: <?php echo isset($showSuccess) && $showSuccess ? 'block' : 'none'; ?>;
            margin-top: 15px;
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Add Blood Donor</h2>

        <form method="POST" id="donorForm">

            <input type="text" name="name" placeholder="Donor Name" required>

            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
            </select>

            <select name="blood" required>
                <option value="">Blood Group</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
            </select>

            <input type="text" name="phone" placeholder="Phone Number" required>

            <textarea name="address" placeholder="Address" required></textarea>

            <input type="number" name="units" placeholder="Units Donated (e.g. 1)" value="1" min="1">

            <button type="submit" name="save">Save Donor</button>
           
            <div id="successMessage">
                ✅ Donor information submitted successfully!
            </div>
            
        </form>

    </div>

    <!-- SIMPLE JAVASCRIPT - Hide message after 3 seconds -->
    <script>
        // Check if success message exists and is visible
        var msg = document.getElementById('successMessage');
        
        // If message is visible, hide it after 3 seconds
        if (msg.style.display === 'block') {
            setTimeout(function() {
                msg.style.display = 'none';
            }, 3000);
        }
    </script>

</body>

</html>