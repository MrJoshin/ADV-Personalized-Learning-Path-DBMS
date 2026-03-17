<?php
include 'db.php';
// Access control
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login.php"); exit();
}
$sid = $_SESSION['user_id'];
$sname = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html><head><title>Student Dashboard</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>Welcome, <?php echo $sname; ?> (Student)</h2>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>
<div class="dashboard">
  <h3>Student Menu</h3>
  <a href="view_courses.php">View Courses</a>
  <a href="view_faculty.php">View Faculty</a>
  <a href="student_preference.php">My Learning Preference</a>
  <a href="student_performance.php">My Performance</a>
  <a href="student_recommendation.php">My Recommendations</a>
  <a href="student_feedback.php">My Feedback</a>
</div>
</body></html>
 
