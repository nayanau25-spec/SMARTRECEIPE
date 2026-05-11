<?php
include "db.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM register WHERE username='$username' LIMIT 1";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) >= 1){
    $row = mysqli_fetch_assoc($result);

    if($password === $row['password']){
        // ✅ Redirect to recipefinder.php
        echo "<script>alert('Login Successful');window.location='recipefinder.php';</script>";
    } else {
        echo "<script>alert('Invalid Password');window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('User Not Found');window.location='login.php';</script>";
}
?>
