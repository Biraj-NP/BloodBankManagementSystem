<!-- request.php -->
<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['save']))
{
    $patient = mysqli_real_escape_string($conn, $_POST['patient']);
    $blood = mysqli_real_escape_string($conn, $_POST['blood']);
    $units = mysqli_real_escape_string($conn, $_POST['units']);
    $hospital = mysqli_real_escape_string($conn, $_POST['hospital']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    $sql = "INSERT INTO blood_requests
            (patient_name, blood_group, units_required, hospital, contact)
            VALUES
            ('$patient', '$blood', '$units', '$hospital', '$contact')";

    if(mysqli_query($conn, $sql))
    {
        $message = "<script>
                        alert('Blood Request Submitted Successfully!');
                        window.location='request.php';
                    </script>";
    }
    else
    {
        $message = "<script>
                        alert('Error: " . addslashes(mysqli_error($conn)) . "');
                    </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Request</title>

    <style>
    body{
        font-family:Arial, sans-serif;
        background:#f4f4f4;
        margin:0;
        padding:0;
    }

    .container{
        width:500px;
        margin:50px auto;
        background:white;
        padding:25px;
        border-radius:10px;
        box-shadow:0 0 10px rgba(0,0,0,0.1);
    }

    h2{
        text-align:center;
        color:red;
    }

    input, select{
        width:100%;
        padding:10px;
        margin:8px 0;
        border:1px solid #ccc;
        border-radius:5px;
        box-sizing:border-box;
    }

    button{
        width:100%;
        padding:12px;
        background:red;
        color:white;
        border:none;
        border-radius:5px;
        cursor:pointer;
        font-size:16px;
    }

    button:hover{
        background:darkred;
    }
    </style>
</head>
<body>

<?php echo $message; ?>

<div class="container">

    <h2>Blood Request Form</h2>

    <form method="POST">

        <input type="text"
               name="patient"
               placeholder="Patient Name"
               required>

        <select name="blood" required>
            <option value="">Select Blood Group</option>
            <option>A+</option>
            <option>A-</option>
            <option>B+</option>
            <option>B-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>O+</option>
            <option>O-</option>
        </select>

        <input type="number"
               name="units"
               placeholder="Units Required"
               required>

        <input type="text"
               name="hospital"
               placeholder="Hospital Name"
               required>

        <input type="text"
               name="contact"
               placeholder="Contact Number"
               required>

        <button type="submit" name="save">
            Submit Request
        </button>

    </form>

</div>

</body>
</html>
