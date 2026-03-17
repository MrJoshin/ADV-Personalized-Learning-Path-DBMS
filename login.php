<?php
include 'db.php';
// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    if($_SESSION['user_type'] == 'student')
        header("Location: student_dashboard.php");
    else
        header("Location: faculty_dashboard.php");
    exit();
}
$error = "";
if(isset($_POST['login'])) {
    $uid  = mysqli_real_escape_string($conn, $_POST['user_id']);
    $pwd  = $_POST['password'];
    $type = $_POST['user_type']; // 'student' or 'faculty'

    $sql = "SELECT l.password_hash, l.user_id,
            IF(l.user_type='student', s.name, f.name) AS uname
            FROM login l
            LEFT JOIN student s ON l.user_type='student' AND l.user_id=s.student_id
            LEFT JOIN faculty f ON l.user_type='faculty' AND l.user_id=f.faculty_id
            WHERE l.user_id='$uid' AND l.user_type='$type' AND l.is_active=1";

    $res = $conn->query($sql);
    if($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if(password_verify($pwd, $row['password_hash'])) {
            $_SESSION['user_id']   = $row['user_id'];
            $_SESSION['user_name'] = $row['uname'];
            $_SESSION['user_type'] = $type;
            $conn->query("UPDATE login SET last_login=NOW()
                          WHERE user_id='$uid' AND user_type='$type'");
            if($type == 'student')
                header("Location: student_dashboard.php");
            else
                header("Location: faculty_dashboard.php");
            exit();
        } else { $error = "Incorrect password!"; }
    } else { $error = "User ID not found!"; }
}
?>
<!DOCTYPE html>
<html><head><title>Login</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="login-box">
  <h2>Learning Path Management System</h2>
  <?php if($error) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <label>Login As:</label><br>
    <select name="user_type">
      <option value="student">Student</option>
      <option value="faculty">Faculty</option>
    </select><br><br>
    <label>ID:</label><br>
    <input type="text" name="user_id" placeholder="Enter your ID"><br><br>
    <label>Password:</label><br>
    <input type="password" name="password" placeholder="Enter password"><br><br>
    <input type="submit" name="login" value="Login">
  </form>
  <br>
  <a href="admin_dashboard.php">Admin Portal (No Login)</a>
</div>
</body></html>
 
