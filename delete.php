<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'dbconfig.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Delete the record
$stmt = $pdo->prepare("DELETE FROM applications WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
