<!-- donation.php -->
<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

/* ✅ FIXED: use correct column name (CHANGE HERE if needed) */
// $donors = $conn->query("SELECT id, name FROM donors");
// $donors = $conn->query("SELECT id, donor_name FROM donors");
// $donors = $conn->query("SELECT id, fullname FROM donors");
$donors = $conn->query("SELECT id, donor_name FROM donors");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $donor_id = $_POST['donor_id'];
    $donation_date = $_POST['donation_date'];
    $units_donated = $_POST['units_donated'];
    $remarks = $_POST['remarks'];

    $sql = "INSERT INTO donations (donor_id, donation_date, units_donated, remarks)
            VALUES ('$donor_id', '$donation_date', '$units_donated', '$remarks')";

  if ($conn->query($sql)) {
    echo "<script>alert('Donation added successfully!');</script>";
    } else {
    echo "<script>alert('Error: " . addslashes($conn->error) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Donation</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .box {
            width: 400px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #d32f2f;
            color: white;
            border: none;
        }

        .msg {
            color: green;
        }

         #successMessage {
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

    <div class="box">
        <h2>🩸 Add Donation</h2>

        <?php if ($message) echo "<p class='msg'>$message</p>"; ?>

        <form method="POST">

            <select name="donor_id" required>
                <option value="">Select Donor</option>

                <?php while ($row = $donors->fetch_assoc()) { ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['donor_name'] ?>
                    </option>
                <?php } ?>

            </select>

            <input type="date" name="donation_date" required>

            <input type="number" name="units_donated" value="1" min="1" required>

            <textarea name="remarks" placeholder="Remarks"></textarea>

            <button type="submit">Save Donation</button>
             <p id="successMessage">✅ Donation information submitted successfully!</p>
        </form>
    </div>

</body>

</html>
<script>
    document.getElementById("donorForm").addEventListener("submit", function(e) {

        // PHP मा save नगर्ने भए मात्र यो लाइन राख्नुहोस्।
        e.preventDefault();

        document.getElementById("successMessage").style.display = "block";

        // Form खाली गर्ने
        this.reset();

        // 3 सेकेन्डपछि message लुकाउने
        setTimeout(function() {
            document.getElementById("successMessage").style.display = "none";
        }, 3000);

    });
</script>