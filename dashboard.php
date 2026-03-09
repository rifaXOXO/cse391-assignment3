<?php
session_start();
if(!isset($_SESSION['admin'])) die("Access denied");

include "../db.php";

$result = $conn->query("
SELECT a.id, u.name AS client_name, u.email, a.car_license, a.engine_number, a.appointment_date, m.name AS mechanic_name
FROM appointments a
JOIN users u ON a.user_id = u.id
JOIN mechanics m ON a.mechanic_id = m.id
WHERE a.status='active'
ORDER BY a.appointment_date ASC
");
?>


<link rel="stylesheet" href="../style.css">

<div class="container">

  <h2>Admin Dashboard</h2>

  <div class="table-wrapper">
    <table class="dashboard-table">
      <tr>
        <th>Client</th>
        <th>Email</th>
        <th>Car License</th>
        <th>Engine</th>
        <th>Date</th>
        <th>Mechanic</th>
        <th>Actions</th>
      </tr>

      <?php while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?= $row['client_name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['car_license'] ?></td>
        <td><?= $row['engine_number'] ?></td>
        <td><?= $row['appointment_date'] ?></td>
        <td><?= $row['mechanic_name'] ?></td>
        <td>
          <a class="edit-btn" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
          <br>
          <a class="cancel-btn" href="cancel.php?id=<?= $row['id'] ?>">Cancel</a>
        </td>
      </tr>
      <?php } ?>

    </table>
  </div>
</div>