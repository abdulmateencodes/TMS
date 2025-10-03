<?php
require 'authentication.php'; // admin authentication check 

// auth check
$user_id      = $_SESSION['admin_id']     ?? null;
$user_name    = $_SESSION['name']         ?? null;
$security_key = $_SESSION['security_key'] ?? null;

if ($user_id === null || $security_key === null) {
    header('Location: index.php');
    exit;
}

// check admin
$user_role = $_SESSION['user_role'] ?? null;
if ($user_role != 1) {
    header('Location: task-info.php');
    exit;
}

$page_name = "Admin";
include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">
       <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li class="active"><a href="manage-admin.php">Manage Admin</a></li>
        <li><a href="admin-manage-user.php">Manage Employee</a></li>
        <li ><a href="manage-manager.php">Manage Manager</a></li>
        <li><a href="manage-teamleader.php">Manage Team Leader</a></li>
      </ul>
      <div class="gap"></div>
      <div class="table-responsive">
        <table class="table table-condensed table-custom">
          <thead>
            <tr>
              <th>Serial No.</th>
              <th>Name</th>
              <th>Email</th>
              <th>Username</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $sql = "SELECT * FROM tbl_admin WHERE user_role = 1 ORDER BY user_id ASC";
            $info = $obj_admin->manage_all_info($sql);

            $serial = 1;
            while ($row = $info->fetch(PDO::FETCH_ASSOC)) { 
            ?>
              <tr>
                <td><?php echo $serial++; ?></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td>
                  <a title="Update Admin" href="update-admin.php?admin_id=<?php echo (int)$row['user_id']; ?>">
                    <span class="glyphicon glyphicon-edit"></span>
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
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
