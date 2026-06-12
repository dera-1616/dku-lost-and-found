<?php 
// የዳታቤዝ ግንኙነት
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKU Lost and Found</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <img src="log.jpg" alt="DKU Logo" class="university-logo">
        <div class="header-text">
            <h1>Debark University</h1>
           <marquee><p>Lost and Found Management System</p></marquee>
        </div>
    </div>
</header>

<div class="nav-bar">
    <a href="index.php">All Items</a>
    <a href="index.php?status=Lost">Lost Items</a>
    <a href="index.php?status=Found">Found Items</a>
    <a href="registration.php" class="btn-report-nav">Report Item</a>
    <a href="contact.php">Contact Admin</a>
    <a href="login.php" class="logout-link">Logout</a>
</div>

<div class="search-container">
    <form action="index.php" method="GET" class="search-form">
        <input type="text" name="find" class="search-bar" placeholder="Search for items (e.g. Laptop, ID Card)..." value="<?php echo isset($_GET['find']) ? htmlspecialchars($_GET['find']) : ''; ?>">
        <button type="submit" class="btn-search">Search</button>
    </form>
</div>

<div class="items-grid">
    <?php 
    // የመፈለጊያ ሎጂክ
    $search_query = "";
    $conditions = [];

    if(isset($_GET['find']) && !empty($_GET['find'])){
        $find = mysqli_real_escape_string($conn, $_GET['find']);
        $conditions[] = "(item_name LIKE '%$find%' OR description LIKE '%$find%' OR category LIKE '%$find%')";
    }

    if(isset($_GET['status'])){
        $status = mysqli_real_escape_string($conn, $_GET['status']);
        $conditions[] = "status='$status'";
    }

    if (count($conditions) > 0) {
        $search_query = " WHERE " . implode(' AND ', $conditions);
    }

    $query = "SELECT * FROM item" . $search_query . " ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="item-card">
                <div class="item-image">
                    <?php if(!empty($row['image'])): ?>
                        <img src="uploads/<?php echo $row['image']; ?>" alt="Item Image">
                    <?php else: ?>
                        <div class="no-image-box">No Image</div>
                    <?php endif; ?>
                    <span class="status-badge <?php echo strtolower($row['status']); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </div>
                
                <div class="item-info">
                    <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                    <p class="category">📁 <?php echo $row['category']; ?></p>
                    <p class="location">📍 <?php echo htmlspecialchars($row['location']); ?></p>
                    
                    <?php if(!empty($row['phone'])): ?>
                        <a href="tel:<?php echo $row['phone']; ?>" class="contact-btn">📞 Contact</a>
                    <?php else: ?>
                        <button class="contact-btn no-phone">No Phone</button>
                    <?php endif; ?>

                    <div class="view-footer">
                        <span>Verified Post</span>
                    </div>
                </div>
            </div>
            <?php 
        }
    } else {
        echo "<div class='no-results'><p>No items found. Try searching for something else!</p></div>";
    }
    ?>
</div>



<footer>
    <p>&copy; <?php echo date('Y'); ?> Debark University Lost and Found System</p>
</footer>

</body>
</html>