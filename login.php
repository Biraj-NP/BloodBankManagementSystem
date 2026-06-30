<!-- login.php -->
<?php
session_start();
include("db.php");

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];

            echo "<script>
                    alert('Login Successful!');
                    window.location='dashboard.php';
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Invalid Password!');
                  </script>";
        }
    } else {
        echo "<script>
                alert('User Not Found!');
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blood Bank Login</title>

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
            height: 100vh;
            background: linear-gradient(135deg, #ff4b5c, #d32f2f, #7f0000);
            overflow: hidden;
        }

        /* Floating Blood Drops */

        .drop {
            position: absolute;
            color: rgba(255, 255, 255, .15);
            font-size: 40px;
            animation: float 8s linear infinite;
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
            left: 65%;
            animation-delay: 4s;
        }

        .drop:nth-child(4) {
            left: 90%;
            animation-delay: 1s;
        }

        @keyframes float {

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

            width: 370px;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .3);
            animation: popup .8s;

        }

        @keyframes popup {

            from {
                transform: scale(.6);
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

        .input-group {

            position: relative;
            margin: 15px 0;

        }

        .input-group input {

            width: 100%;
            padding: 13px 40px 13px 40px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: .3s;

        }

        .input-group input:focus {

            outline: none;
            border-color: #d32f2f;
            box-shadow: 0 0 10px rgba(211, 47, 47, .3);

        }

        .input-group i {

            position: absolute;
            left: 12px;
            top: 15px;
            color: #888;

        }

        .eye {

            position: absolute;
            right: 12px;
            top: 15px;
            cursor: pointer;
            color: #777;

        }

        button {

            width: 100%;
            padding: 13px;
            background: #d32f2f;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            transition: .3s;

        }

        button:hover {

            background: #a00000;
            transform: translateY(-2px);

        }

        button:active {

            transform: scale(.98);

        }

        p {

            margin-top: 20px;
            text-align: center;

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

        <h2>Blood Bank Login</h2>

        <form method="POST">

            <div class="input-group">

                <i class="fa-solid fa-envelope"></i>

                <input type="email" name="email" placeholder="Enter Email" required>

            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input type="password" name="password" placeholder="Enter Password" id="password" required>

                <span class="eye" onclick="togglePassword()">
                    <i class="fa-solid fa-eye" id="eye"></i>
                </span>

            </div>

            <button type="submit" name="login">
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register Now</a>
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