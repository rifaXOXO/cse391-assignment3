<?php
session_start();
include "db.php"; 

if(isset($_POST['signup'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "Email already taken";
    } else {
        $conn->query("INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')");
        if($conn->error){
            die("SQL Error: " . $conn->error);
        }

        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['user_name'] = $name;

        header("Location: book.php");
        exit();
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>User Sign Up</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
Full Name: <input type="text" name="name" required><br>
<br>
Email: <input type="email" name="email" required><br>
<br>
Password: <input type="password" name="password" required><br>
<br>
<button type="submit" name="signup">Sign Up</button>
</form>
<br>
<p>Already have an account? <a href="userlogin.php">Login</a></p>