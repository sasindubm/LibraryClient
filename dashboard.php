<?php
include 'db.php';
session_start();

// Security Check: Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fine_rate = 10.00; // MUST MATCH THE RATE SET IN YOUR JAVA APP

$sql = "SELECT b.title, br.borrowed_at, br.due_at, br.status,
        DATEDIFF(NOW(), br.due_at) as days_late
        FROM borrows br 
        JOIN books b ON br.book_id = b.id 
        WHERE br.user_id = ? 
        ORDER BY br.borrowed_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$loans = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Dashboard | Library Portal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Member Dashboard</h1>
            <div>
                <span>Logged in as: <b><?php echo htmlspecialchars($_SESSION['name']); ?></b></span> |
                <a href="logout.php" style="color: var(--danger); font-weight: bold;">Logout</a>
            </div>
        </header>
        <hr>

        <div style="margin-bottom: 20px;">
            <a href="index.php" style="text-decoration: none; color: var(--primary);">← Back to Book Search</a>
        </div>

        <h3>My Loan Records</h3>



        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Fine Owed</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($loans) > 0): ?>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($loan['title']); ?></td>
                            <td>
                                <?php if ($loan['status'] == 'active'): ?>
                                    <span class="badge badge-active">ACTIVE</span>
                                <?php else: ?>
                                    <span class="badge badge-returned">RETURNED</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $loan['due_at']; ?></td>
                            <td>
                                <?php
                                if ($loan['status'] == 'active' && $loan['days_late'] > 0) {
                                    $fine = $loan['days_late'] * $fine_rate;
                                    echo "<b style='color:var(--danger)'>Rs. " . number_format($fine, 2) . "</b>";
                                } else {
                                    echo "Rs. 0.00";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">You have no borrowing records.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>