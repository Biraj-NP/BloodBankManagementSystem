<!-- logout.php -->
<?php
session_start();
session_destroy();

echo "<script>
        alert('Logout Successful!');
        window.location='login.php';
      </script>";
exit();
?>

