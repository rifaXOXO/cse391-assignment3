<?php
session_start();
if(!isset($_SESSION['admin'])) die("Access denied");

include "../db.php";

$id = $_GET['id'];

// Fetch existing appointment
$appt = $conn->query("SELECT * FROM appointments WHERE id='$id'")->fetch_assoc();

// Handle form submission
if(isset($_POST['update'])){
    $new_date = $_POST['date'];
    $new_mechanic = $_POST['mechanic'];

    // Check mechanic limit (exclude current appointment)
    $check = $conn->query("
        SELECT COUNT(*) as total 
        FROM appointments 
        WHERE mechanic_id='$new_mechanic' 
          AND appointment_date='$new_date' 
          AND status='active' 
          AND id != '$id'
    ")->fetch_assoc();

    if($check['total'] >= 4){
        $msg = "Mechanic fully booked on this date.";
    } else {
        $conn->query("
            UPDATE appointments 
            SET appointment_date='$new_date', mechanic_id='$new_mechanic' 
            WHERE id='$id'
        ");
        header("Location: dashboard.php");
        exit();
    }
}

// Fetch mechanics for dropdown
$mechs = $conn->query("SELECT * FROM mechanics");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h2>Edit Appointment</h2>

    <?php if(isset($msg)) echo "<p class='error'>$msg</p>"; ?>

    <form method="POST">
        <label for="date">Appointment Date:</label>
        <input type="date" id="date" name="date" value="<?= $appt['appointment_date'] ?>" required>

        <label for="mechanic">Mechanic:</label>
        <select id="mechanic" name="mechanic" required>
            <?php while($m = $mechs->fetch_assoc()):
                $selected = ($m['id'] == $appt['mechanic_id']) ? "selected" : "";
            ?>
            <option value="<?= $m['id'] ?>" <?= $selected ?>><?= $m['name'] ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="update">Update</button>
    </form>

    <a href="dashboard.php" class="back-link">Back to Dashboard</a>
</div>

</body>
</html>