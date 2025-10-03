<?php
require 'authentication.php';

// only managers can access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 3) {
    header('Location:index.php');
    exit;
}

$manager_id = $_SESSION['admin_id'];
$emp_id = isset($_GET['emp_id']) ? intval($_GET['emp_id']) : 0;

if ($emp_id <= 0) {
    header('Location:manage-attendance.php');
    exit;
}

$message = '';
$error = '';

// fetch employee info
$emp_stmt = $obj_admin->db->prepare(
    "SELECT fullname FROM tbl_admin WHERE user_id=:id AND user_role=2"
);
$emp_stmt->execute([':id'=>$emp_id]);
$employee = $emp_stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    header('Location:manage-attendance.php');
    exit;
}

// fetch latest attendance
$att_stmt = $obj_admin->db->prepare(
    "SELECT * FROM attendance_info WHERE atn_user_id=:uid ORDER BY aten_id DESC LIMIT 1"
);
$att_stmt->execute([':uid'=>$emp_id]);
$attendance = $att_stmt->fetch(PDO::FETCH_ASSOC);

// handle form submission
if (isset($_POST['save_attendance'])) {
    $in_time = $_POST['in_time'];
    $out_time = $_POST['out_time'];
    $total_duration = $_POST['total_duration'];

    try {
        if ($attendance) {
            // update existing record
            $upd = $obj_admin->db->prepare(
                "UPDATE attendance_info 
                 SET in_time=:in_time, out_time=:out_time, total_duration=:total_duration 
                 WHERE aten_id=:aid"
            );
            $upd->execute([
                ':in_time'=>$in_time,
                ':out_time'=>$out_time,
                ':total_duration'=>$total_duration,
                ':aid'=>$attendance['aten_id']
            ]);
        } else {
            // insert new record
            $ins = $obj_admin->db->prepare(
                "INSERT INTO attendance_info (atn_user_id, in_time, out_time, total_duration) 
                 VALUES (:uid, :in_time, :out_time, :total_duration)"
            );
            $ins->execute([
                ':uid'=>$emp_id,
                ':in_time'=>$in_time,
                ':out_time'=>$out_time,
                ':total_duration'=>$total_duration
            ]);
        }
        $message = "✅ Attendance updated successfully!";
        // reload updated data
        $att_stmt->execute([':uid'=>$emp_id]);
        $attendance = $att_stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $ex) {
        $error = "❌ Error: ".$ex->getMessage();
    }
}

include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <!-- Navigation Tabs -->
      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li><a href="manage-team.php">Manage Team</a></li>
        <li><a href="view-teams.php">View Teams</a></li>
        <li><a href="manage-attendance.php">Manage Attendance</a></li>
        <li class="active"><a href="#">Edit Attendance</a></li>
      </ul>

      <div class="gap"></div>

      <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <h3>Edit Attendance for <?= htmlspecialchars($employee['fullname']) ?></h3>

      <form method="post" class="form-inline">
        <div class="form-group mb-2 mr-2">
          <label>In Time:</label>
          <input type="datetime-local" name="in_time" class="form-control input-custom" 
                 value="<?= isset($attendance['in_time']) ? date('Y-m-d\TH:i', strtotime($attendance['in_time'])) : '' ?>" required>
        </div>

        <div class="form-group mb-2 mr-2">
          <label>Out Time:</label>
          <input type="datetime-local" name="out_time" class="form-control input-custom" 
                 value="<?= isset($attendance['out_time']) ? date('Y-m-d\TH:i', strtotime($attendance['out_time'])) : '' ?>" required>
        </div>

        <div class="form-group mb-2 mr-2">
          <label>Total Duration:</label>
          <input type="text" name="total_duration" class="form-control input-custom" 
                 value="<?= htmlspecialchars($attendance['total_duration'] ?? '') ?>" placeholder="e.g., 8:00" required>
        </div>

        <button type="submit" name="save_attendance" class="btn btn-success mb-2">Save</button>
      </form>

      <a href="manage-attendance.php" class="btn btn-secondary mt-3">⬅ Back to Attendance</a>

    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
