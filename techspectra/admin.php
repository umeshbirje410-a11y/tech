<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

// Fetch registrations...
// Fetch all registrations
$sql = "SELECT id, team_no, name, uucms_id, phone, sdiv, sem, event FROM registrations ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Registrations</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table {
      border-collapse: collapse;
      width: 100%;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
    }
    th {
      background: #f4f4f4;
    }
  </style>
</head>
<body>
    <p><a href="logout.php">Logout</a></p>
  <h2>Registered Participants</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Team No</th>
        <th>Name</th>
        <th>UUCMS ID</th>
        <th>Phone</th>
        <th>Div</th>
        <th>Sem</th>
        <th>Event</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['team_no']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['uucms_id']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['sdiv']); ?></td>
            <td><?php echo htmlspecialchars($row['sem']); ?></td>
            <td><?php echo htmlspecialchars($row['event']); ?></td>
            <td>
              <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
              <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="9">No registrations found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>