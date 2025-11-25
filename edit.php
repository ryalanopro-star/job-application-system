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

// Fetch the existing record
$stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->execute([$id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) {
    echo "Application not found.";
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE applications SET firstname=?, middlename=?, lastname=?, email=?, phone=?, address=?, gender=?, nationality=? WHERE id=?");
    $stmt->execute([
        $_POST['firstname'],
        $_POST['middlename'],
        $_POST['lastname'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['gender'],
        $_POST['nationality'],
        $id
    ]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Application</h1>
        <form method="POST">
            <label>First Name</label>
            <input type="text" name="firstname" value="<?= htmlspecialchars($app['firstname']); ?>" required>

            <label>Middle Name</label>
            <input type="text" name="middlename" value="<?= htmlspecialchars($app['middlename']); ?>">

            <label>Last Name</label>
            <input type="text" name="lastname" value="<?= htmlspecialchars($app['lastname']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($app['email']); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($app['phone']); ?>">

            <label>Address</label>
            <input type="text" name="address" value="<?= htmlspecialchars($app['address']); ?>">

            <label>Gender</label>
            <select name="gender" required>
                <option value="Male" <?= $app['gender']=='Male'?'selected':''; ?>>Male</option>
                <option value="Female" <?= $app['gender']=='Female'?'selected':''; ?>>Female</option>
                <option value="Other" <?= $app['gender']=='Other'?'selected':''; ?>>Other</option>
            </select>

            <label>Nationality</label>
            <input type="text" name="nationality" value="<?= htmlspecialchars($app['nationality']); ?>">

            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
