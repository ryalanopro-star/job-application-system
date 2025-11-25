<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'dbconfig.php';

// Simple HTTP Basic Auth for demo
$ADMIN_USER = 'admin';
$ADMIN_PASS = 'password'; // change this

if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== $ADMIN_USER || $_SERVER['PHP_AUTH_PW'] !== $ADMIN_PASS) {
    header('WWW-Authenticate: Basic realm="Admin Area"');
    header('HTTP/1.0 401 Unauthorized');
    exit('Authentication required.');
}

// Fetch all applicants
$rows = $pdo->query("SELECT * FROM applications ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Applicants List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Applicants List</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Gender</th>
            <th>Nationality</th>
            <th>Submitted At</th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?=htmlspecialchars($r['id'])?></td>
            <td><?=htmlspecialchars($r['firstname'])?></td>
            <td><?=htmlspecialchars($r['middlename'])?></td>
            <td><?=htmlspecialchars($r['lastname'])?></td>
            <td><?=htmlspecialchars($r['email'])?></td>
            <td><?=htmlspecialchars($r['phone'])?></td>
            <td><?=htmlspecialchars($r['address'])?></td>
            <td><?=htmlspecialchars($r['gender'])?></td>
            <td><?=htmlspecialchars($r['nationality'])?></td>
            <td><?=htmlspecialchars($r['created_at'])?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
