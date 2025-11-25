<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'dbconfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $nationality = $_POST['nationality'];

    $stmt = $pdo->prepare("INSERT INTO applications (firstname, middlename, lastname, email, phone, address, gender, nationality) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$firstname, $middlename, $lastname, $email, $phone, $address, $gender, $nationality])) {
        echo '<div style="text-align:center; padding:10px; background:#d4edda; color:#155724; margin:10px; border-radius:8px;">
                Application submitted successfully! <a href="index.php">Go back</a>
              </div>';
    } else {
        echo '<div style="text-align:center; padding:10px; background:#f8d7da; color:#721c24; margin:10px; border-radius:8px;">
                Failed to submit. <a href="index.php">Go back</a>
              </div>';
    }
} else {
    header("Location: index.php");
    exit;
}
