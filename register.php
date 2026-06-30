<!-- register.php -->
<?php
include("db.php");

$message = "";

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(fullname,email,password)
            VALUES('$fullname','$email','$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Registration Failed!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blood Bank Registration</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #ff4b5c, #d32f2f, #7f0000);
            overflow: hidden;
        }

        /* Floating Blood Drops */

        .drop {
            position: absolute;
            color: rgba(255, 255, 255, .15);
            font-size: 40px;
            animation: drop 8s linear infinite;
        }

        .drop:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
        }

        .drop:nth-child(2) {
            left: 35%;
            animation-delay: 2s;
        }

        .drop:nth-child(3) {
            left: 60%;
            animation-delay: 4s;
        }

        .drop:nth-child(4) {
            left: 85%;
            animation-delay: 1s;
        }

        @keyframes drop {

            0% {
                transform: translateY(-100px);
                opacity: 0;
            }

            20% {
                opacity: 1;
            }

            100% {
                transform: translateY(900px);
                opacity: 0;
            }

        }

        .container {

            width: 380px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .3);
            animation: popup .7s;

        }

        @keyframes popup {

            from {
                transform: scale(.7);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }

        }

        .logo {

            text-align: center;
            font-size: 60px;
            color: #d32f2f;
            margin-bottom: 10px;

        }

        h2 {

            text-align: center;
            color: #d32f2f;
            margin-bottom: 20px;

        }

        .message {

            color: red;
            text-align: center;
            margin-bottom: 15px;

        }

        .input-group {

            position: relative;
            margin-bottom: 15px;

        }

        .input-group input {

            width: 100%;
            padding: 12px 40px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: .3s;

        }

        .input-group input:focus {

            outline: none;
            border-color: #d32f2f;
            box-shadow: 0 0 8px rgba(211, 47, 47, .3);

        }

        .input-group i {

            position: absolute;
            top: 14px;
            left: 12px;
            color: #777;

        }

        .eye {

            position: absolute;
            right: 12px;
            top: 14px;
            cursor: pointer;
            color: #777;

        }

        button {

            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #d32f2f;
            color: white;
            font-size: 17px;
            cursor: pointer;
            transition: .3s;

        }

        button:hover {

            background: #b71c1c;
            transform: translateY(-2px);

        }

        button:active {

            transform: scale(.98);

        }

        p {

            text-align: center;
            margin-top: 18px;

        }

        a {

            text-decoration: none;
            color: #d32f2f;
            font-weight: bold;

        }

        a:hover {

            text-decoration: underline;

        }
    </style>

</head>

<body>

    <div class="drop"><i class="fa-solid fa-droplet"></i></div>
    <div class="drop"><i class="fa-solid fa-droplet"></i></div>
    <div class="drop"><i class="fa-solid fa-droplet"></i></div>
    <div class="drop"><i class="fa-solid fa-droplet"></i></div>

    <div class="container">

        <div class="logo">
            <i class="fa-solid fa-heart-circle-plus"></i>
        </div>

        <h2>Blood Bank Registration</h2>

        <p class="message">
            <?php echo $message; ?>
        </p>

        <form method="POST">

            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="fullname" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input type="password" name="password" id="password" placeholder="Create Password" required>

                <span class="eye" onclick="togglePassword()">
                    <i class="fa-solid fa-eye" id="eye"></i>
                </span>

            </div>

            <button type="submit" name="register">
                <i class="fa-solid fa-user-plus"></i>
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

    <script>
        function togglePassword() {

            let password = document.getElementById("password");
            let eye = document.getElementById("eye");

            if (password.type === "password") {

                password.type = "text";
                eye.classList.remove("fa-eye");
                eye.classList.add("fa-eye-slash");

            } else {

                password.type = "password";
                eye.classList.remove("fa-eye-slash");
                eye.classList.add("fa-eye");

            }

        }
    </script>

</body>

</html>