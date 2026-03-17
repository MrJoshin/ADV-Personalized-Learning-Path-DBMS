<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login.php"); exit();
}
$sid = $_SESSION['user_id'];
$msg = "";

// Add feedback
if(isset($_POST['submit'])) {
    $fid  = mysqli_real_escape_string($conn, $_POST['faculty_id']);
    $mesg = mysqli_real_escape_string($conn, $_POST['message']);
    // feedback_id AUTO-GENERATED
    $conn->query("INSERT INTO feedback(student_id, faculty_id, message)
                  VALUES('$sid', '$fid', '$mesg')");
    $msg = "Feedback submitted successfully!";
}

// Delete own feedback
if(isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    $conn->query("DELETE FROM feedback
                  WHERE feedback_id='$did' AND student_id='$sid'");
    header("Location: student_feedback.php");
    exit();
}

// Get all faculty for dropdown
$faculty_list = $conn->query("SELECT * FROM faculty");

// Get own feedback
$my_feedback = $conn->query(
    "SELECT f.feedback_id, f.message, f.created_at,
            fc.name AS faculty_name
     FROM feedback f
     LEFT JOIN faculty fc ON f.faculty_id = fc.faculty_id
     WHERE f.student_id = '$sid'
     ORDER BY f.created_at DESC"
);
?>
<!DOCTYPE html>
<html><head><title>My Feedback</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>My Feedback</h2>
  <a href="student_dashboard.php">Back</a>
</div>
<?php if($msg) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
<h3>Submit Feedback</h3>
<form method="POST">
  Faculty:<br>
  <select name="faculty_id">
    <?php while($f = $faculty_list->fetch_assoc()): ?>
      <option value="<?php echo $f['faculty_id']; ?>">
        <?php echo $f['name']; ?></option>
    <?php endwhile; ?>
  </select><br><br>
  Message:<br>
  <textarea name="message" rows="4" cols="50"
    placeholder="Write your feedback about the recommendation or course...">
  </textarea><br><br>
  <input type="submit" name="submit" value="Submit Feedback">
</form>
<h3>My Previous Feedback</h3>
<table border="1">
  <tr><th>ID</th><th>Faculty</th><th>Message</th>
      <th>Date</th><th>Action</th></tr>
<?php while($row = $my_feedback->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row['feedback_id']; ?></td>
    <td><?php echo $row['faculty_name']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><a href="?delete=<?php echo $row['feedback_id']; ?>"
       onclick="return confirm('Delete this feedback?')">Delete</a></td>
  </tr>
<?php endwhile; ?>
</table>
</body></html>
 
