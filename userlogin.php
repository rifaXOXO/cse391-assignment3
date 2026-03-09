<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows == 1){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: book.php");
            exit();
        } else {
            $error = "Incorrect password";
        }
    } else {
        $error = "Email not found";
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>User Login</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
Email: <input type="email" name="email" required><br>
<br>
<br>
Password: <input type="password" name="password" required><br>
<br>
<br>
<button type="submit" name="login">Login</button>
</form>

<hr>
<a href="usersignup.php">Sign Up</a><br>
<br>
<a href="adminlogin.php"><button>Admin Login</button></a>