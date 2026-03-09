<?php
session_start(); 
include "../db.php";

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if($username === 'admin' && $password === '1234'){
   
        $_SESSION['admin'] = true;

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<div class="container">

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">

Username:
<input type="text" name="username" required>

Password:
<input type="password" name="password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>