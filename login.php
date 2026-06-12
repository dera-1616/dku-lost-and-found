<?php 
include 'config.php';


if(isset($_POST['login'])){
   $username = mysqli_real_escape_string($conn, $_POST['username']);
   $password = mysqli_real_escape_string($conn, $_POST['password']);

   $result = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");

   if(mysqli_num_rows($result) > 0) {
       $row = mysqli_fetch_assoc($result);
       
       // የተጠቃሚውን መረጃ በሴሽን እንይዛለን
       $_SESSION['username'] = $row['username'];

       // ዋናው ሎጂክ እዚህ ጋር ነው፡
       // ዩዘርኔሙ 'admin' ከሆነ ወደ ዳሽቦርድ፣ ካልሆነ ወደ index ይሄዳል
       if($username == 'admin') {
           header('location:admin_dashboard.php');
       } else {
           header('location:index.php');
       }
   } else {
       echo "<script>alert('Wrong username or password');</script>";
   }
} 
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>DKU Login</title>
</head>
<body>
    <div class="auth-container">
        <div style="text-align:center; margin-bottom:20px;">
            <img src="log.jpg" alt="Logo" style="width:80px;">
            
            <h2>DKU Login</h2>
        </div>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-search" style="width:100%">Log In</button>
        </form>
        <p style="text-align:center; margin-top:15px;">
            Don't have an account? <a href="signup.php" style="color:#002147; font-weight:bold;">signup here</a>
        </p>
    </div>
</body>
</html>