<?php
include 'db.php';
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lib_id = trim($_POST['lib_id']);
    $password = $_POST['password'];

    // Convert LIB-0001 to 1
    $numeric_id = (int) str_replace('LIB-', '', $lib_id);

    // 1. Only search by ID. Don't include the password in the SQL query.
    $stmt = $pdo->prepare("SELECT * FROM members WHERE internal_id = ?");
    $stmt->execute([$numeric_id]);
    $user = $stmt->fetch();

    // 2. Use password_verify to check the plain text input against the hash in DB
    if ($user && password_verify($password, $user['password'])) {
        // Success!
        $_SESSION['user_id'] = $user['internal_id'];
        $_SESSION['name'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        // Fail! (Keep the error message vague for security)
        $error = "Invalid Member ID or Password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login | Library Portal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="max-width: 400px; margin-top: 100px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Library Portal</h1>
            <p>Member Sign In</p>
        </div>

        <?php if ($error): ?>
            <div style="color: var(--danger); background: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="lib_id">Member ID</label>
            <input type="text" id="lib_id" name="lib_id" placeholder="LIB-0001" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>

            <button type="submit" style="width: 100%; margin-top: 10px;">Login</button>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 0.9em;">
            <p>Don't have a web account? <a href="register.php" style="color: var(--primary); font-weight: bold;">Register here</a></p>
            <p><a href="index.php" style="text-decoration: none; color: #777;">← Back to Catalog</a></p>
        </div>
    </div>
</body>

</html>