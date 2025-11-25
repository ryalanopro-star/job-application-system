<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'dbconfig.php';

// Fetch applications
$stmt = $pdo->query("SELECT * FROM applications ORDER BY id DESC");
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Optional message
$message = '';
if(isset($_GET['msg'])) { $message = $_GET['msg']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Web Developer Registry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <!-- FORM -->
    <div class="form-card">
        <h1>Web Developer Registry</h1>
        <?php if($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form action="handforms.php" method="POST">
            <label>First Name</label>
            <input type="text" name="firstname" required>

            <label>Middle Name</label>
            <input type="text" name="middlename">

            <label>Last Name</label>
            <input type="text" name="lastname" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone</label>
            <input type="text" name="phone">

            <label>Address</label>
            <input type="text" name="address">

            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label>Nationality</label>
            <input type="text" name="nationality">

            <button type="submit">Submit</button>
        </form>
    </div>

    <!-- SYSTEM LOG -->
    <div class="table-card">
        <h2>System Log</h2>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>First</th>
                <th>Middle</th>
                <th>Last</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Gender</th>
                <th>Nationality</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if($applications): ?>
                <?php foreach($applications as $app): ?>
                    <tr>
                        <td><?= $app['id']; ?></td>
                        <td><?= htmlspecialchars($app['firstname']); ?></td>
                        <td><?= htmlspecialchars($app['middlename']); ?></td>
                        <td><?= htmlspecialchars($app['lastname']); ?></td>
                        <td><?= htmlspecialchars($app['email']); ?></td>
                        <td><?= htmlspecialchars($app['phone']); ?></td>
                        <td><?= htmlspecialchars($app['address']); ?></td>
                        <td><?= htmlspecialchars($app['gender']); ?></td>
                        <td><?= htmlspecialchars($app['nationality']); ?></td>
                        <td><?= $app['created_at']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $app['id']; ?>"><button class="action-btn edit-btn">Edit</button></a>
                            <a href="delete.php?id=<?= $app['id']; ?>" onclick="return confirm('Are you sure?');"><button class="action-btn delete-btn">Delete</button></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="11" style="text-align:center;">No applications yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
