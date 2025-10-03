<?php
require 'authentication.php'; // admin authentication check 

// auth check
$user_id = $_SESSION['admin_id'];
$user_name = $_SESSION['name'];
$security_key = $_SESSION['security_key'];
if ($user_id == NULL || $security_key == NULL) {
    header('Location: index.php');
    exit;
}

// check admin 
$user_role = $_SESSION['user_role'];
if ($user_role != 1) {
  header('Location: task-info.php');
  exit;
}

// delete team leader
if (isset($_GET['delete_teamleader']) && isset($_GET['admin_id'])) {
  $action_id = $_GET['admin_id'];

  try {
      // Delete related tasks
      $task_sql = "DELETE FROM task_info WHERE t_user_id = :id";
      $delete_task = $obj_admin->db->prepare($task_sql);
      $delete_task->bindParam(':id', $action_id, PDO::PARAM_INT);
      $delete_task->execute();

      // Delete attendance
      $attendance_sql = "DELETE FROM attendance_info WHERE atn_user_id = :id";
      $delete_attendance = $obj_admin->db->prepare($attendance_sql);
      $delete_attendance->bindParam(':id', $action_id, PDO::PARAM_INT);
      $delete_attendance->execute();
      
      // Delete team leader
      $sql = "DELETE FROM tbl_admin WHERE user_id = :id";
      $stmt = $obj_admin->db->prepare($sql);
      $stmt->bindParam(':id', $action_id, PDO::PARAM_INT);
      $stmt->execute();

      header("Location: manage-teamleader.php?msg=deleted");
      exit;

  } catch (Exception $e) {
      echo "Error deleting team leader: " . $e->getMessage();
  }
}

// promote team leader to manager
if (isset($_GET['promote_teamleader']) && isset($_GET['admin_id'])) {
  $promote_id = $_GET['admin_id'];

  $promote_sql = "UPDATE tbl_admin SET user_role = 3 WHERE user_id = :id";
  $stmt = $obj_admin->db->prepare($promote_sql);
  $stmt->bindParam(':id', $promote_id, PDO::PARAM_INT);
  $stmt->execute();

  header("Location: manage-teamleader.php?msg=promoted");
  exit;
}

$page_name = "Admin";
include("include/sidebar.php");
?>

<!-- Team Leader Listing -->
<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">
      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li><a href="manage-admin.php">Manage Admin</a></li>
        <li><a href="admin-manage-user.php">Manage Employee</a></li>
        <li><a href="manage-manager.php">Manage Manager</a></li>
        <li class="active"><a href="manage-teamleader.php">Manage Team Leader</a></li>
      </ul>
      <div class="gap"></div>

      <?php if (isset($_GET['msg']) && $_GET['msg'] == "deleted"): ?>
        <div class="alert alert-danger">Team Leader deleted successfully!</div>
      <?php elseif (isset($_GET['msg']) && $_GET['msg'] == "promoted"): ?>
        <div class="alert alert-success">Team Leader promoted to Manager!</div>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table table-condensed table-custom">
          <thead>
            <tr>
              <th>Serial No.</th>
              <th>Fullname</th>
              <th>Email</th>
              <th>Username</th>
              <th>Department</th>
              <th>Temp Password</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            $sql = "SELECT * FROM tbl_admin WHERE user_role = 4 ORDER BY user_id DESC";
            $info = $obj_admin->manage_all_info($sql);
            $serial  = 1;
            $num_row = $info->rowCount();
              if ($num_row == 0) {
                echo '<tr><td colspan="7">No Team Leader found</td></tr>';
              }
            while ($row = $info->fetch(PDO::FETCH_ASSOC)) {
          ?>
            <tr>
              <td><?php echo $serial; $serial++; ?></td>
              <td><?php echo htmlspecialchars($row['fullname']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['username']); ?></td>
              <td><?php echo htmlspecialchars($row['department']); ?></td>
              <td><?php echo htmlspecialchars($row['temp_password']); ?></td>
              <td>
                <a title="Update Team Leader" href="update-teamleader.php?admin_id=<?php echo $row['user_id']; ?>">
                  <span class="glyphicon glyphicon-edit"></span>
                </a>&nbsp;&nbsp;

                <a title="Promote to Manager" href="?promote_teamleader=1&admin_id=<?php echo $row['user_id']; ?>" onclick="return confirm('Are you sure you want to promote this Team Leader to Manager?');">
                  <span class="glyphicon glyphicon-arrow-up"></span>
                </a>&nbsp;&nbsp;

                <a title="Delete" href="?delete_teamleader=1&admin_id=<?php echo $row['user_id']; ?>" onclick="return check_delete();">
                  <span class="glyphicon glyphicon-trash"></span>
                </a>
              </td>
            </tr>
          <?php  } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function check_delete(){
    return confirm('Are you sure you want to delete this Team Leader? This action cannot be undone.');
}
</script>

<?php
if (isset($_SESSION['update_user_pass'])) {
  echo '<script>alert("Password updated successfully");</script>';
  unset($_SESSION['update_user_pass']);
}
include("include/footer.php");
?>
