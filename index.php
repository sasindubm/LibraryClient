<?php
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query to find books by Title or ISBN
$sql = "SELECT title, author, isbn, category, available_copies 
        FROM books 
        WHERE title LIKE ? OR isbn LIKE ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$search%", "%$search%"]);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Catalog | Search</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Library Catalog</h1>
            <div>
                <a href="login.php">Member Login</a> |
                <a href="register.php">Register Account</a>
            </div>
        </header>
        <hr>

        <div class="search-box" style="text-align: center; padding: 20px 0;">
            <h2>Find a Book</h2>
            <form method="GET">
                <input type="text" name="search" placeholder="Enter Title, Author or ISBN..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search Catalog</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Availability</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($books) > 0): ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                            <td><?php echo htmlspecialchars($book['category']); ?></td>
                            <td>
                                <?php if ($book['available_copies'] > 0): ?>
                                    <span class="badge badge-active">In Stock (<?php echo $book['available_copies']; ?>)</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #f8d7da; color: #721c24;">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No books found matching your search.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>