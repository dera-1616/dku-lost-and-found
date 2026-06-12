<?php 
include 'config.php'; 

if(isset($_POST['submit_item'])){
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $phone = $_POST['phone']; // አዲሱ የፎን ዳታ
    
    $image_name = $_FILES['image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image_name);

    // SQL query ከ phone ጋር
    $query = "INSERT INTO item (item_name, description, category, status, location, phone, image) 
              VALUES ('$item_name', '$description', '$category', '$status', '$location', '$phone', '$image_name')";

    if(mysqli_query($conn, $query)){
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        echo "<script>alert('Item reported successfully!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Report Item - DKU</title>
</head>
<body>
<div class="auth-container">
    <h2>Report New Item</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="item_name" placeholder="Item Name" required>
        <input type="text" name="phone" placeholder="Your Phone Number (e.g. 0912...)" required>
        
        <select name="category">
            <option value="ID Card">ID Card</option>
            <option value="Laptop">Laptop</option>
            <option value="Phone">Phone</option>
            <option value="Keys">Keys</option>
             <option value="Other">Other</option>
        </select>

        <select name="status">
            <option value="Lost">Lost</option>
            <option value="Found">Found</option>
        </select>

        <input type="text" name="location" placeholder="Where was it?" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="file" name="image" required>
        
        <button type="submit" name="submit_item">Submit Report</button>
    </form>
</div>
</body>
</html>