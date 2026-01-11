<?php
include 'db.php';

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lib_id = trim($_POST['lib_id']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Convert LIB-0001 to 1
        $numeric_id = (int) str_replace('LIB-', '', $lib_id);

        // Check if the Admin has already created this Member ID in the Java App
        $stmt = $pdo->prepare("SELECT * FROM members WHERE internal_id = ?");
        $stmt->execute([$numeric_id]);
        $member = $stmt->fetch();

        if ($member) {
            // SECURE: Hash the password before saving
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE members SET password = ? WHERE internal_id = ?");
            $update->execute([$hashed_password, $numeric_id]);

            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $error = "Invalid Member ID. Please contact the Librarian to get registered first.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Member Registration | Library Portal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="max-width: 500px; margin-top: 50px;">
        <h2 style="text-align: center;">Activate Web Account</h2>
        <p style="text-align: center; color: #666;">Enter the Member ID provided by the library staff to set your password.</p>

        <?php if ($error): ?>
            <div style="color: var(--danger); background: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div style="color: var(--success); background: #d4edda; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Member ID (e.g., LIB-0001)</label>
            <input type="text" name="lib_id" placeholder="LIB-0001" required>

            <label>New Password</label>
            <input type="password" name="password" placeholder="Create a strong password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Repeat your password" required>

            <button type="submit" style="width: 100%; margin-top: 10px;">Register Account</button>
        </form>

        <div style="margin-top: 20px; text-align: center;">
            <a href="login.php" style="text-decoration: none; color: var(--primary);">Already have a password? Login here</a>
        </div>
    </div>
</body>

</html>