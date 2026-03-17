<?php
include 'db.php';
$msg = "";

if(isset($_POST['create'])) {
    $uid  = intval($_POST['user_id']);
    $type = $_POST['user_type'];
    $pwd  = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if user exists
    if($type == 'student') {
        $check = $conn->query("SELECT student_id FROM student
                               WHERE student_id='$uid'");
    } else {
        $check = $conn->query("SELECT faculty_id FROM faculty
                               WHERE faculty_id='$uid'");
    }

    if($check->num_rows > 0) {
        if($conn->query("INSERT INTO login(user_id, user_type, password_hash)
                         VALUES('$uid','$type','$pwd')")) {
            $msg = "Login created successfully!";
        } else {
            $msg = "Error: Login may already exist. " . $conn->error;
        }
    } else {
        $msg = "Error: $type ID $uid does not exist!";
    }
}

$students = $conn->query("SELECT student_id, name FROM student");
$faculty  = $conn->query("SELECT faculty_id, name FROM faculty");
?>
<!DOCTYPE html>
<html><head><title>Create Login</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>Create Student / Faculty Login</h2>
  <a href="admin_dashboard.php">Back to Admin</a>
</div>
<?php if($msg) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
<form method="POST">
  User Type:<br>
  <select name="user_type">
    <option value="student">Student</option>
    <option value="faculty">Faculty</option>
  </select><br><br>
  User ID (Student or Faculty ID):<br>
  <input type="number" name="user_id"><br><br>
  Password:<br>
  <input type="password" name="password"><br><br>
  <input type="submit" name="create" value="Create Login">
</form>
<h3>Existing Students</h3>
<table border="1">
  <tr><th>ID</th><th>Name</th></tr>
  <?php while($s = $students->fetch_assoc()): ?>
    <tr><td><?php echo $s['student_id']; ?></td>
        <td><?php echo $s['name']; ?></td></tr>
  <?php endwhile; ?>
</table>
<h3>Existing Faculty</h3>
<table border="1">
  <tr><th>ID</th><th>Name</th></tr>
  <?php while($f = $faculty->fetch_assoc()): ?>
    <tr><td><?php echo $f['faculty_id']; ?></td>
        <td><?php echo $f['name']; ?></td></tr>
  <?php endwhile; ?>
</table>
</body></html>
 
