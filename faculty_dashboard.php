<?php
include 'db.php';
// Access control
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'faculty') {
    header("Location: login.php"); exit();
}
$fid = $_SESSION['user_id'];
$fname = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html><head><title>Faculty Dashboard</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>Welcome, <?php echo $fname; ?> (Faculty)</h2>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>
<div class="dashboard">
  <h3>Faculty Menu</h3>
  <a href="view_courses.php">View Courses</a>
  <a href="view_students.php">View Students</a>
  <a href="view_faculty.php">View Faculty</a>
  <a href="faculty_performance.php">Manage Performance</a>
  <a href="faculty_view_preferences.php">View Student Preferences</a>
  <a href="faculty_view_recommendations.php">View Student Recommendations</a>
  <a href="faculty_view_feedback.php">View Feedback</a>
</div>
</body></html>
 
