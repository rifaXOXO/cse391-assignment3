<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: userlogin.php");
    exit();
}
include "db.php";

if(isset($_POST['book'])){
    $user_id = $_SESSION['user_id'];
    $mechanic = $_POST['mechanic'];
    $car_license = $_POST['license'];
    $engine = $_POST['engine'];
    $date = $_POST['date'];

    $check = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE mechanic_id='$mechanic' AND appointment_date='$date' AND status='active'")->fetch_assoc();
    
    if($check['total'] >= 4){
        $msg = "Mechanic fully booked on this date.";
    } else {
        $conn->query("INSERT INTO appointments(user_id, mechanic_id, car_license, engine_number, appointment_date) VALUES('$user_id','$mechanic','$car_license','$engine','$date')");
        $msg = "Appointment booked successfully!";
    }
}
?>
<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>Hello, <?= $_SESSION['user_name'] ?>! Book Your Appointment</h2>
<?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

<form method="POST">
Car License: <input type="text" name="license" required><br>
<br>
<br>
Engine Number: <input type="text" name="engine" required><br>
<br>
<br>
Appointment Date: <input type="date" name="date" required><br>
<br>
<br>
Mechanic:
<select name="mechanic">
<?php
$mechs = $conn->query("SELECT * FROM mechanics");
while($m = $mechs->fetch_assoc()){
    echo "<option value='".$m['id']."'>".$m['name']."</option>";
}
?>
</select><br><br>
<button type="submit" name="book">Book Appointment</button>
</form>

<a href="logout.php">Logout</a>