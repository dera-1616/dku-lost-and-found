<?php include 'config.php';
if(isset($_POST['register'])){
   $username = $_POST['username'];
   $email = $_POST['email'];
   $password = $_POST['password']; 

   $sql = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
   if(mysqli_query($conn, $sql)) { header('location:login.php'); }
} ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Join DKU Lost & Found</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register" class="btn-search" style="width:100%">Register</button>
        </form>
    </div>
</body>
</html>