<?php
require 'authentication.php'; // admin authentication check 

// Auth check
$user_id = $_SESSION['admin_id'];
$user_name = $_SESSION['name'];
$security_key = $_SESSION['security_key'];
$user_role = $_SESSION['user_role'];
if ($user_id == NULL || $security_key == NULL) {
    header('Location: index.php');
    exit;
}

// Delete attendance
if(isset($_GET['delete_attendance'])){
    $action_id = $_GET['aten_id'];
    $sql = "DELETE FROM attendance_info WHERE aten_id = :id";
    $sent_po = "attendance-info.php";
    $obj_admin->delete_data_by_this_method($sql,$action_id,$sent_po);
}

// Punch In
if(isset($_POST['add_punch_in'])){
   $obj_admin->add_punch_in($_POST);
}

// Punch Out
if(isset($_POST['add_punch_out'])){
    $obj_admin->add_punch_out($_POST);
}

// Role mapping function
function getUserRoleName($role_id){
    switch($role_id){
        case 1: return "Admin";
        case 3: return "Manager";
        case 4: return "TeamLeader";
        case 2: return "Employee";
        default: return "Unknown";
    }
}

$page_name="Attendance";
include("include/sidebar.php");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">
      <div class="row">
        <div class="col-md-8 ">
          <div class="btn-group">
            <?php 
            $sql = "SELECT * FROM attendance_info WHERE atn_user_id = $user_id AND out_time IS NULL";
            $info = $obj_admin->manage_all_info($sql);
            $num_row = $info->rowCount();
            if($num_row == 0){
            ?>
            <div class="btn-group">
              <form method="post" action="">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                <button type="submit" name="add_punch_in" class="btn btn-primary btn-lg rounded">Clock In</button>
              </form>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <center><h3>Manage Attendance</h3></center>
      <div class="gap"></div>

      <div class="table-responsive">
        <table class="table table-condensed table-custom">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Name</th>
              <th>Department</th>
              <th>In Time</th>
              <th>Out Time</th>
              <th>Total Duration</th>
              <th>Role</th>
              <?php if($user_role == 1){ ?>
              <th>Action</th>
              <?php } ?>
            </tr>
          </thead>
          <tbody>
          <?php 
            // Only Admin sees all, others see themselves
            if($user_role == 1){ // Admin
                $sql = "SELECT a.*, b.fullname, b.user_role, b.department 
                        FROM attendance_info a
                        LEFT JOIN tbl_admin b ON a.atn_user_id = b.user_id
                        ORDER BY a.aten_id DESC";
            } else {
                $sql = "SELECT a.*, b.fullname, b.user_role, b.department
                        FROM attendance_info a
                        LEFT JOIN tbl_admin b ON a.atn_user_id = b.user_id
                        WHERE a.atn_user_id = $user_id
                        ORDER BY a.aten_id DESC";
            }

            $info = $obj_admin->manage_all_info($sql);
            if(!$info){
                echo '<tr><td colspan="8">Error fetching data</td></tr>';
            } else {
                $serial = 1;
                $num_row = $info->rowCount();
                if($num_row == 0){
                    echo '<tr><td colspan="8">No Data found</td></tr>';
                }
                while($row = $info->fetch(PDO::FETCH_ASSOC)){
          ?>
          <tr>
            <td><?php echo $serial; $serial++; ?></td>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['department']; ?></td>
            <td><?php echo $row['in_time']; ?></td>
            <td><?php echo $row['out_time']; ?></td>
            <td>
              <?php
              if($row['total_duration'] == null){
                  $date = new DateTime('now', new DateTimeZone('Asia/Manila'));
                  $current_time = $date->format('Y-m-d H:i:s');
                  $dteStart = new DateTime($row['in_time']);
                  $dteEnd   = new DateTime($current_time);
                  $dteDiff  = $dteStart->diff($dteEnd);
                  echo $dteDiff->format("%H:%I:%S"); 
              } else {
                  echo $row['total_duration'];
              }
              ?>
            </td>
            <td><?php echo getUserRoleName($row['user_role']); ?></td>

            <?php if($row['out_time'] == null && $user_id == $row['atn_user_id']){ ?>
            <td>
              <form method="post" action="">
                  <input type="hidden" name="punch_in_time" value="<?php echo $row['in_time']; ?>">
                  <input type="hidden" name="aten_id" value="<?php echo $row['aten_id']; ?>">
                  <button type="submit" name="add_punch_out" class="btn btn-danger btn-xs rounded">Clock Out</button>
              </form>
            </td>
            <?php } else { ?>
            <td class="text-center">------</td>
            <?php } ?>

            <?php if($user_role == 1){ ?>
            <td>
                <a title="Delete" href="?delete_attendance=delete_attendance&aten_id=<?php echo $row['aten_id']; ?>" onclick="return check_delete();">
                    <span class="glyphicon glyphicon-trash"></span>
                </a>
            </td>
            <?php } else { ?>
            <td></td>
            <?php } ?>
          </tr>
          <?php 
                }
            } 
          ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
include("include/footer.php");
?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
function check_delete(){
    return confirm('Are you sure you want to delete this record?');
}
</script>
