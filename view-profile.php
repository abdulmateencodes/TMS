<?php
require 'authentication.php'; // session check

// Session
$user_id    = $_SESSION['admin_id'] ?? null;
$user_role  = $_SESSION['user_role'] ?? null;
if (!$user_id) {
    header("Location: index.php");
    exit;
}

// fetch user info
$stmt = $obj_admin->db->prepare("SELECT * FROM tbl_admin WHERE user_id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Role mapping
function getUserRoleName($role_id){
    switch($role_id){
        case 1: return "Admin";
        case 2: return "Employee";
        case 3: return "Manager";
        case 4: return "Team Leader";
        default: return "Unknown";
    }
}

$page_name = "Profile";
include("include/sidebar.php");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">
      <center><h3>My Profile</h3></center>
      <div class="gap"></div>

      <div class="table-responsive">
        <?php if ($user): ?>
        <table class="table table-condensed table-custom">
          <thead>
            <tr>
              <th>Field</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><b>Name</b></td>
              <td><?php echo htmlspecialchars($user['fullname']); ?></td>
            </tr>
            <tr>
              <td><b>Email</b></td>
              <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
            <tr>
              <td><b>Role</b></td>
              <td><?php echo getUserRoleName($user['user_role']); ?></td>
            </tr>
            <tr>
              <!-- <td><b>Joined On</b></td>
              <td>
                <?php 
                  echo isset($user['created_at']) 
                      ? date("d M, Y", strtotime($user['created_at'])) 
                      : "N/A"; 
                ?>
              </td> -->
            </tr>
          </tbody>
        </table>
        <?php else: ?>
          <div class="alert alert-danger">User data not found!</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
