<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login.php"); exit();
}
$sid = $_SESSION['user_id'];
$msg = "";

// Check if preference already exists
$existing = $conn->query("SELECT * FROM learningpreference
                           WHERE student_id='$sid'");
$row = $existing->num_rows > 0 ? $existing->fetch_assoc() : null;

// Add or Update
if(isset($_POST['save'])) {
    $pref = mysqli_real_escape_string($conn, $_POST['preference']);
    if($row) {
        // Update
        $conn->query("UPDATE learningpreference
                      SET preference='$pref'
                      WHERE student_id='$sid'");
        $msg = "Preference updated!";
    } else {
        // Insert (pref_id AUTO-GENERATED)
        $conn->query("INSERT INTO learningpreference(student_id, preference)
                      VALUES('$sid','$pref')");
        $msg = "Preference saved!";
    }
    // Trigger auto-recommendation after saving preference
    include 'recommend.php';
    generateRecommendations($conn, $sid);
    header("Location: student_preference.php");
    exit();
}
// Refresh
$existing = $conn->query("SELECT * FROM learningpreference
                           WHERE student_id='$sid'");
$row = $existing->num_rows > 0 ? $existing->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html><head><title>My Learning Preference</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="topbar">
  <h2>My Learning Preference</h2>
  <a href="student_dashboard.php">Back</a>
</div>
<?php if($msg) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
<form method="POST">
  <label>Select Your Learning Preference:</label><br><br>
  <select name="preference">
    <option value="Video lectures"
      <?php if($row && $row['preference']=='Video lectures') echo 'selected'; ?>>
      Video Lectures</option>
    <option value="Hands-on projects"
      <?php if($row && $row['preference']=='Hands-on projects') echo 'selected'; ?>>
      Hands-on Projects</option>
    <option value="Classroom lectures"
      <?php if($row && $row['preference']=='Classroom lectures') echo 'selected'; ?>>
      Classroom Lectures</option>
    <option value="Self-study materials"
      <?php if($row && $row['preference']=='Self-study materials') echo 'selected'; ?>>
      Self-study Materials</option>
  </select><br><br>
  <input type="submit" name="save"
         value="<?php echo $row ? 'Update' : 'Save'; ?> Preference">
</form>
<?php if($row): ?>
<p><strong>Current Preference:</strong> <?php echo $row['preference']; ?></p>
<?php endif; ?>
</body></html>
 
