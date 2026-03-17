<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login.php"); exit();
}
$sid = $_SESSION['user_id'];

// Auto-generate recommendations first
include 'recommend.php';
generateRecommendations($conn, $sid);

// Now fetch and display
$sql = "SELECT r.rec_id, c.name AS course_name, c.credits,
               c.difficulty, r.reason, r.created_at
        FROM recommendation r
        JOIN course c ON r.course_id = c.course_id
        WHERE r.student_id = '$sid'
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html><head><title>My Recommendations</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>My Recommendations</h2>
  <a href="student_dashboard.php">Back</a>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>
<table border="1">
  <tr><th>ID</th><th>Course</th><th>Credits</th>
      <th>Difficulty</th><th>Reason</th><th>Date</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['rec_id']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['credits']; ?></td>
    <td><?php echo $row['difficulty']; ?></td>
    <td><?php echo $row['reason']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
  </tr>
<?php endwhile; ?>
</table>
</body></html>
 
