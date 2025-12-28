<?php

session_start();
$_SESSION['m_id']='mem002';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = mysqli_connect("localhost:3307", "root", "");

    if ($conn->connect_error) {
        die("Connection Failed: " . mysqli_error($conn));
    }

    $sql = "CREATE DATABASE IF NOT EXISTS library";
    $conn->query($sql);

    mysqli_select_db($conn, 'library');

    $sql = "CREATE TABLE IF NOT EXISTS contact_us (
        c_m_id VARCHAR(6) ,
        c_fname VARCHAR(50) NOT NULL,
        c_lname VARCHAR(50) NOT NULL,
        c_email VARCHAR(50) NOT NULL UNIQUE,
        c_contact_number INT(11) NOT NULL,
        c_message TEXT NOT NULL
    )";
    $conn->query($sql);

    $m_id = $_SESSION['m_id'];
    $fname = mysqli_real_escape_string($conn, $_POST["fname"]);
    $lname = mysqli_real_escape_string($conn, $_POST["lname"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $cnumber = mysqli_real_escape_string($conn, $_POST["cnumber"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    $sql = "INSERT INTO contact_us (c_m_id,c_fname, c_lname, c_email, c_contact_number, c_message) VALUES 
            ('$m_id', '$fname', '$lname', '$email', '$cnumber', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Successfully submitted! We will contact you soon via email or contact number.');</script>";
        echo"<script>window.history.back();</script>" ;
        exit;
    } else {
        echo "<script>alert('Error submitting: . mysqli_error($conn)');</script>";
        echo"<script>window.history.back();</script>" ;
        exit;
    }

    mysqli_close($conn);
}
?>
