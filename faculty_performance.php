<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'faculty') {
    header("Location: login.php"); exit();
}
$msg = "";

// Add performance
if(isset($_POST['add'])) {
    $stu = mysqli_real_escape_string($conn, $_POST['student_id']);
    $cou = mysqli_real_escape_string($conn, $_POST['course_id']);
    $grd = mysqli_real_escape_string($conn, $_POST['grade']);
    // perf_id AUTO-GENERATED
    if($conn->query("INSERT INTO performance(student_id, course_id, grade)
                     VALUES('$stu','$cou','$grd')")) {
        // Auto-generate recommendations after grade is added
        include 'recommend.php';
        generateRecommendations($conn, $stu);
        $msg = "Performance added and recommendations updated!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

// Edit performance
if(isset($_POST['update'])) {
    $pid = intval($_POST['perf_id']);
    $grd = mysqli_real_escape_string($conn, $_POST['grade']);
    $conn->query("UPDATE performance SET grade='$grd' WHERE perf_id='$pid'");
    $msg = "Performance updated!";
}

// Get students and courses for dropdowns
$students = $conn->query("SELECT * FROM student");
$courses  = $conn->query("SELECT * FROM course");

// Get all performance records
$all_perf = $conn->query(
    "SELECT p.perf_id, s.name AS student_name,
            c.name AS course_name, p.grade, p.created_at
     FROM performance p
     JOIN student s ON p.student_id = s.student_id
     JOIN course c ON p.course_id = c.course_id
     ORDER BY p.created_at DESC"
);
?>
<!DOCTYPE html>
<html><head><title>Manage Performance</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>Manage Performance</h2>
  <a href="faculty_dashboard.php">Back</a>
</div>
<?php if($msg) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
<h3>Add Student Grade</h3>
<form method="POST">
  Student:<br>
  <select name="student_id">
    <?php
    $students->data_seek(0);
    while($s = $students->fetch_assoc()):
    ?>
      <option value="<?php echo $s['student_id']; ?>">
        <?php echo $s['name']; ?></option>
    <?php endwhile; ?>
  </select><br><br>
  Course:<br>
  <select name="course_id">
    <?php
    $courses->data_seek(0);
    while($c = $courses->fetch_assoc()):
    ?>
      <option value="<?php echo $c['course_id']; ?>">
        <?php echo $c['name']; ?></option>
    <?php endwhile; ?>
  </select><br><br>
  Grade:<br>
  <select name="grade">
    <option>A</option><option>B+</option><option>B</option>
    <option>C+</option><option>C</option><option>D</option>
    <option>F</option>
  </select><br><br>
  <input type="submit" name="add" value="Add Grade">
</form>
<h3>All Performance Records</h3>
<table border="1">
  <tr><th>ID</th><th>Student</th><th>Course</th>
      <th>Grade</th><th>Date</th><th>Edit</th></tr>
<?php while($row = $all_perf->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['perf_id']; ?></td>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td>
      <form method="POST" style="display:inline;">
        <input type="hidden" name="perf_id" value="<?php echo $row['perf_id']; ?>">
        <select name="grade">
          <?php foreach(['A','B+','B','C+','C','D','F'] as $g): ?>
            <option <?php if($row['grade']==$g) echo 'selected'; ?>>
              <?php echo $g; ?></option>
          <?php endforeach; ?>
        </select>
        <input type="submit" name="update" value="Update">
      </form>
    </td>
    <td><?php echo $row['created_at']; ?></td>
    <td>Editable above</td>
  </tr>
<?php endwhile; ?>
</table>
</body></html>
