<?php
include "db.php";

/* 🔹 Read SequenceNumber from file */
$sequenceFile = __DIR__ . "/generatedid.txt";

if(file_exists($sequenceFile)){
    $SequenceNumber = trim(file_get_contents($sequenceFile));
}else{
    die("Sequence file not found");
}

/* 🔹 Get form data */
$username = $_POST['username'];
$password = $_POST['password'];   // plain password
$phone = $_POST['phonenumber'];
$email = $_POST['emailid'];

/* 🔹 Insert including SequenceNumber (NO HASHING) */
$sql = "INSERT INTO register(SequenceNumber, username, password, phonenumber, emailid)
        VALUES('$SequenceNumber', '$username', '$password', '$phone', '$email')";

if(mysqli_query($conn, $sql)){
    echo "<script>alert('Registration Successful');window.location='login.php';</script>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>
