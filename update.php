<?php 
include 'config.php'; 

// 1. መጀመሪያ ያለውን ዳታ (ስልክ ቁጥርን ጨምሮ) ለፎርሙ ማምጣት
if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM item WHERE id = $id");
    $data = mysqli_fetch_assoc($res);
}

// 2. ዳታው ተስተካክሎ ሲላክ (Update logic)
if(isset($_POST['update_item'])){
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); // አዲሱ ስልክ ቁጥር
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];
    $loc = mysqli_real_escape_string($conn, $_POST['location']);

    // SQL UPDATE ከ phone ጋር
    $sql = "UPDATE item SET 
            item_name='$name', 
            phone='$phone', 
            description='$desc', 
            status='$status', 
            location='$loc' 
            WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Updated successfully!'); window.location='index.php';</script>";
    } else {
        echo "Error updating: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Update Item - DKU</title>
</head>
<body>
<div class="auth-container" style="width: 450px;">
    <h2>Update Item Info</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label>Item Name:</label>
        <input type="text" name="item_name" value="<?php echo htmlspecialchars($data['item_name']); ?>" required>

        <label>Contact Phone:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>" required>

        <label>Status:</label>
        <select name="status">
            <option value="Lost" <?php if($data['status'] == 'Lost') echo 'selected'; ?>>Lost</option>
            <option value="Found" <?php if($data['status'] == 'Found') echo 'selected'; ?>>Found</option>
        </select>

        <label>Location:</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($data['location']); ?>" required>

        <label>Description:</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($data['description']); ?></textarea>
        
        <button type="submit" name="update_item" class="btn-search">Save Changes</button>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php" style="text-decoration: none; color: #666;">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>