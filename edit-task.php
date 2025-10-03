<?php
require 'authentication.php'; // Check authentication

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;
$security_key = $_SESSION['security_key'] ?? null;

if (!$user_id || !$security_key) {
    header('Location: index.php');
    exit();
}

$task_id = $_GET['task_id'] ?? null;
if (!$task_id) {
    header('Location: task-info.php');
    exit();
}

// Update task if form submitted
if (isset($_POST['update_task_info'])) {
    $obj_admin->update_task_info($_POST, $task_id, $user_role);

    // redirect after update to reload fresh data
    header("Location: edit-task.php?task_id=" . $task_id);
    exit();
}

$page_name = "Edit Task";
include("include/sidebar.php");

// Fetch task info
$sql = "SELECT * FROM task_info WHERE task_id = :task_id";
$stmt = $obj_admin->db->prepare($sql);
$stmt->execute([':task_id' => $task_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom rounded-0">
      <div class="row">
        <div class="col-md-8 col-md-offset-2">
          <div class="well rounded-0">
            <h3 class="text-center bg-primary" style="padding:7px;">Edit Task</h3><br>

            <form class="form-horizontal" role="form" action="" method="post" autocomplete="off">
              <div class="form-group">
                <label class="control-label">Task Title</label>
                <input type="text" name="task_title" class="form-control rounded-0" 
                  value="<?= htmlspecialchars($row['t_title']) ?>" required <?= $user_role != 1 ? 'readonly' : '' ?>>
              </div>

              <div class="form-group">
                <label class="control-label">Task Description</label>
                <textarea name="task_description" class="form-control rounded-0" rows="5"><?= htmlspecialchars($row['t_description']) ?></textarea>
              </div>

              <div class="form-group">
                <label class="control-label">Start Time</label>
                <input type="text" name="t_start_time" id="t_start_time" class="form-control rounded-0" 
                  value="<?= $row['t_start_time'] ?>">
              </div>

              <div class="form-group">
                <label class="control-label">End Time</label>
                <input type="text" name="t_end_time" id="t_end_time" class="form-control rounded-0" 
                  value="<?= $row['t_end_time'] ?>">
              </div>

              <div class="form-group">
                <label class="control-label">Assign To</label>
                <?php 
                  $sql_users = "SELECT user_id, fullname FROM tbl_admin WHERE user_role = 2";
                  $users = $obj_admin->manage_all_info($sql_users);
                ?>
                <select name="assign_to" class="form-control rounded-0" <?= $user_role != 1 ? 'readonly' : '' ?>>
                  <option value="">Select</option>
                  <?php while($u = $users->fetch(PDO::FETCH_ASSOC)) { ?>
                    <option value="<?= $u['user_id'] ?>" <?= $u['user_id']==$row['t_user_id']?'selected':'' ?>>
                      <?= htmlspecialchars($u['fullname']) ?>
                    </option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label class="control-label">Status</label>
                <select name="status" class="form-control rounded-0">
                  <option value="0" <?= $row['status']==0?'selected':'' ?>>Not Started</option>
                  <option value="1" <?= $row['status']==1?'selected':'' ?>>In Progress</option>
                  <option value="2" <?= $row['status']==2?'selected':'' ?>>Completed</option>
                </select>
              </div>

              <div class="form-group">
                <button type="submit" name="update_task_info" class="btn btn-primary-custom">Update Task</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  flatpickr('#t_start_time', { enableTime: true, dateFormat: "Y-m-d H:i" });
  flatpickr('#t_end_time', { enableTime: true, dateFormat: "Y-m-d H:i" });
</script>

<?php include("include/footer.php"); ?>
