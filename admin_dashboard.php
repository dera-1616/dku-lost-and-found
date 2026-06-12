<?php
include 'config.php';
// እዚህ ጋር 'items' የነበረውን ወደ 'item' ቀይሬዋለሁ
$sql = "SELECT * FROM item ORDER BY id DESC"; 
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - DKU Lost and Found</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ለአድሚን ገጽ የሚሆን ተጨማሪ ትንሽ ስታይል */
        .admin-container { padding: 20px; max-width: 1200px; margin: auto; }
        .admin-table { width: 100%; border-collapse: collapse; background: white; }
        .admin-table th, .admin-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .admin-table th { background-color: #002147; color: white; }
        .btn-back { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background: #002147; color: #ffcc00; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <div class="header-content">
        <img src="log.jpg" alt="DKU Logo" class="university-logo" style="width:100px;">
        <div class="header-text">
            <h1>Admin Control Panel</h1>
            <p>DKU Lost and Found Management</p>
        </div>
    </div>
</header>

<div class="admin-container">
    <a href="index.php" class="btn-back">⬅ Back to Home</a>
    <h2>Manage All Reported Items</h2>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Status</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                <td><?php echo $row['category']; ?></td>
                <td>
                    <span class="status-badge <?php echo strtolower($row['status']); ?>" style="padding: 5px; border-radius: 3px; color: white; background: <?php echo ($row['status']=='Lost' ? '#d9534f' : '#5cb85c'); ?>;">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td>
                    <a href="update.php?id=<?php echo $row['id']; ?>" style="color: #0056b3; text-decoration: none; font-weight: bold;">✏ Edit</a> | 
                    <a href="delete.php?id=<?php echo $row['id']; ?>" style="color: #d9534f; text-decoration: none; font-weight: bold;" onclick="return confirm('Are you sure you want to delete this item?')">🗑 Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>