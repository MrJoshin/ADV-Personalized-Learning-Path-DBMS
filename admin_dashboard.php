<?php
include 'db.php';
// Admin has no login - direct access
?>
<!DOCTYPE html>
<html><head><title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>Admin Portal</h2>
  <a href="login.php" class="logout-btn">Back to Login</a>
</div>
<div class="dashboard">
  <h3>Student Management</h3>
  <a href="add_student.php">Add Student</a>
  <a href="view_students.php">View / Edit / Delete Students</a>

  <h3>Faculty Management</h3>
  <a href="add_faculty.php">Add Faculty</a>
  <a href="view_faculty.php">View / Edit / Delete Faculty</a>

  <h3>Course Management</h3>
  <a href="add_course.php">Add Course</a>
  <a href="view_courses.php">View / Edit / Delete Courses</a>

  <h3>Reports</h3>
  <a href="admin_performance.php">View All Performance</a>
  <a href="admin_preferences.php">View All Preferences</a>
  <a href="admin_recommendations.php">View All Recommendations</a>
  <a href="admin_feedback.php">View All Feedback</a>

  <h3>Login Management</h3>
  <a href="admin_create_login.php">Create Student/Faculty Login</a>
</div>
</body></html>
 
