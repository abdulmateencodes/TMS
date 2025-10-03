<?php
require 'authentication.php'; // admin authentication check 

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// auth check
$user_id      = $_SESSION['admin_id']     ?? null;
$user_name    = $_SESSION['name']         ?? null;
$security_key = $_SESSION['security_key'] ?? null;

if ($user_id === null || $security_key === null) {
    header('Location: index.php');
    exit;
}

// only Admin can access
$user_role = $_SESSION['user_role'] ?? null;
if ($user_role != 1) {
    header('Location: task-info.php');
    exit;
}

/* ================= Promote to Team Leader ================== */
if (isset($_GET['promote_id'])) {
    $promote_id = intval($_GET['promote_id']);
    $sql = "UPDATE tbl_admin SET user_role = 4 WHERE user_id = :id";
    $stmt = $obj_admin->db->prepare($sql);
    if ($stmt->execute([':id' => $promote_id])) {
        $_SESSION['msg'] = "Employee promoted to Team Leader successfully!";
    } else {
        $_SESSION['msg'] = "Error promoting employee.";
    }
    header("Location: admin-manage-user.php");
    exit;
}

/* ================= Delete User ================== */
if (isset($_GET['delete_user']) && isset($_GET['admin_id'])) {
    $action_id = intval($_GET['admin_id']); 
    try {
        // delete related tasks
        $delete_task = $obj_admin->db->prepare("DELETE FROM task_info WHERE t_user_id = :id");
        $delete_task->execute([':id' => $action_id]);

        // delete related attendance
        $delete_attendance = $obj_admin->db->prepare("DELETE FROM attendance_info WHERE atn_user_id = :id");
        $delete_attendance->execute([':id' => $action_id]);


        
        // delete employee
        $delete_user = $obj_admin->db->prepare("DELETE FROM tbl_admin WHERE user_id = :id");
        $delete_user->execute([':id' => $action_id]);

        $_SESSION['msg'] = "Employee deleted successfully!";
        header("Location: admin-manage-user.php");
        exit;
    } catch (Exception $e) {
        $_SESSION['msg'] = "Error deleting employee: " . $e->getMessage();
        header("Location: admin-manage-user.php");
        exit;
    }
}

/* ================= Add Employee ================== */
if (isset($_POST['add_new_employee'])) {
    $_POST['department'] = $_POST['em_department'] ?? null;
    $error = $obj_admin->add_new_user($_POST, 2); // force role = 2 (employee)
}

$page_name = "Admin";
include("include/sidebar.php");
?>

<!-- Employee Add Modal -->
<div class="modal fade" id="myModal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close " data-dismiss="modal">&times;</button>
        <h2 class="modal-title text-center">Add Employee Info</h2>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <?php if (isset($error)) { ?>
              <h5 class="alert alert-danger"><?php echo htmlspecialchars($error); ?></h5>
            <?php } ?>
            <form role="form" action="" method="post" autocomplete="off">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label text-p-reset">Fullname</label>
                  <input type="text" name="em_fullname" class="form-control input-custom" required>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Username</label>
                  <input type="text" name="em_username" class="form-control input-custom" required>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Email</label>
                  <input type="email" name="em_email" class="form-control input-custom" required>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Department</label>
                  <select name="em_department" class="form-control input-custom" required>
                    <option value="">-- Select Department --</option>
                    <option value="Junior Developer">Junior Developer</option>
                    <option value="Mid Level Developer">Mid Level Developer</option>
                    <option value="Senior Developer">Senior Developer</option>
                    <option value="Project Manager">Project Manager</option>
                  </select>
                </div>
                <div class="form-group">
                  <button type="submit" name="add_new_employee" class="btn btn-primary btn-menu">Add Employee</button>
                  <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Modal -->

<div class="row">
  <div class="col-md-12">
    <div class="row">
      <div class="well well-custom">

        <?php if (isset($_SESSION['msg'])) { ?>
          <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
        <?php } ?>

        <?php if (isset($error)) { ?>
        <script type="text/javascript">
          $('#myModal').modal('show');
        </script>
        <?php } ?>

        <?php if ($user_role == 1) { ?>
          <div class="btn-group">
            <button class="btn btn-info btn-menu" data-toggle="modal" data-target="#myModal">Add New Employee</button>
          </div>
        <?php } ?>

        <ul class="nav nav-tabs nav-justified nav-tabs-custom">
          <li><a href="manage-admin.php">Manage Admin</a></li>
          <li class="active"><a href="admin-manage-user.php">Manage Employee</a></li>
          <li><a href="manage-manager.php">Manage Manager</a></li>
          <li><a href="manage-teamleader.php">Manage Team Leader</a></li>
        </ul>

        <div class="gap"></div>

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
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              // use prepared statement to avoid syntax errors
              $stmt = $obj_admin->db->prepare("SELECT * FROM tbl_admin WHERE user_role = :role ORDER BY user_id DESC");
              $stmt->execute([':role' => 2]);
              $serial = 1;

              if ($stmt->rowCount() == 0) {
                echo '<tr><td colspan="7">No Data Found</td></tr>';
              }

              while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
              ?>
              <tr>
                <td><?php echo $serial++; ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
                <td><?php echo htmlspecialchars($row['temp_password']); ?></td>
                <td>
                  <div class="btn-group" role="group">
                    <!-- Update -->
                    <a class="btn btn-sm" title="Update Employee" 
                       href="update-employee.php?admin_id=<?php echo $row['user_id']; ?>">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>

                    <!-- Promote -->
                    <a class="btn btn-sm" title="Promote to Team Leader" 
                       href="?promote_id=<?php echo $row['user_id']; ?>" 
                       onclick="return confirm('Promote this employee to Team Leader?');">
                      <span class="glyphicon glyphicon-arrow-up"></span>
                    </a>

                    <!-- Delete -->
                    <a class="btn btn-sm" title="Delete Employee" 
                       href="?delete_user=1&admin_id=<?php echo $row['user_id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this employee?');">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>
                  </div>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<?php
if (isset($_SESSION['update_user_pass'])) {
  echo '<script>alert("Password updated successfully");</script>';
  unset($_SESSION['update_user_pass']);
}
include("include/footer.php");
?>
