<?php
require 'authentication.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 3) {
    header('Location:index.php');
    exit;
}

$manager_id = $_SESSION['admin_id'];
$message = '';

// date selection
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// get leader_id if selected
$leader_id = isset($_GET['leader_id']) ? intval($_GET['leader_id']) : 0;

// Handle "Mark Leave" button click
if (isset($_POST['mark_leave']) && isset($_POST['emp_id']) && isset($_POST['date'])) {
    $emp_id = intval($_POST['emp_id']);
    $date = $_POST['date'];

    // check if attendance already exists
    $check = $obj_admin->db->prepare(
        "SELECT * FROM attendance_info WHERE atn_user_id=:uid AND attendance_date=:date"
    );
    $check->execute([':uid'=>$emp_id, ':date'=>$date]);
    $att = $check->fetch(PDO::FETCH_ASSOC);

    if ($att) {
        // update status to Leave
        $update = $obj_admin->db->prepare(
            "UPDATE attendance_info SET status='Leave' WHERE aten_id=:id"
        );
        $update->execute([':id'=>$att['aten_id']]);
    } else {
        // insert leave
        $insert = $obj_admin->db->prepare(
            "INSERT INTO attendance_info(atn_user_id, attendance_date, status) VALUES (:uid,:date,'Leave')"
        );
        $insert->execute([':uid'=>$emp_id, ':date'=>$date]);
    }

    $message = "✅ Employee marked as Leave!";
}

// fetch leaders under manager
$leaders = $obj_admin->db->prepare(
    "SELECT user_id, fullname FROM tbl_admin WHERE user_role=4 AND manager_id=:m"
);
$leaders->execute([':m'=>$manager_id]);
$leaders = $leaders->fetchAll(PDO::FETCH_ASSOC);

// fetch employees under leader
$employees = [];
$leader_name = '';
if ($leader_id > 0) {
    $stmt = $obj_admin->db->prepare(
        "SELECT user_id, fullname, department, user_role FROM tbl_admin WHERE manager_id=:l AND user_role=2"
    );
    $stmt->execute([':l'=>$leader_id]);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $leader_stmt = $obj_admin->db->prepare("SELECT fullname FROM tbl_admin WHERE user_id=:id");
    $leader_stmt->execute([':id'=>$leader_id]);
    $leader_name = $leader_stmt->fetchColumn();

    // auto-mark absent for employees without attendance
    foreach ($employees as $emp) {
        $att_check = $obj_admin->db->prepare(
            "SELECT * FROM attendance_info WHERE atn_user_id=:uid AND attendance_date=:date"
        );
        $att_check->execute([':uid'=>$emp['user_id'], ':date'=>$selected_date]);
        $att_exists = $att_check->fetch(PDO::FETCH_ASSOC);

        if (!$att_exists) {
            $insert_absent = $obj_admin->db->prepare(
                "INSERT INTO attendance_info(atn_user_id, attendance_date, status) VALUES (:uid,:date,'Absent')"
            );
            $insert_absent->execute([':uid'=>$emp['user_id'], ':date'=>$selected_date]);
        }
    }
}

// role mapping function
function getUserRoleName($role_id){
    switch($role_id){
        case 1: return "Admin";
        case 3: return "Manager";
        case 4: return "TeamLeader";
        case 2: return "Employee";
        default: return "Unknown";
    }
}

$page_name="Manage-Attendance";
include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li><a href="manage-team.php">Manage Team</a></li>
        <li><a href="view-teams.php">View Teams</a></li>
        <li class="active"><a href="#">Manage Attendance</a></li>
      </ul>

      <div class="gap"></div>

      <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <!-- Date & Leader Select -->
      <form method="get" class="form-inline mb-3">
        <input type="date" name="date" class="form-control input-custom" value="<?= $selected_date ?>" required>
        <select name="leader_id" class="form-control input-custom" required>
          <option value="">Select Team Leader</option>
          <?php foreach ($leaders as $l): ?>
            <option value="<?= $l['user_id'] ?>" <?= $leader_id==$l['user_id']?'selected':'' ?>>
              <?= htmlspecialchars($l['fullname']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Load</button>
      </form>

      <?php if($leader_id && $employees): ?>
      <h3>Attendance on <?= htmlspecialchars($selected_date) ?> for Employees under <?= htmlspecialchars($leader_name) ?></h3>

      <div class="table-responsive mt-3">
        <table class="table table-condensed table-custom table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Department</th>
              <th>Status</th>
              <th>In Time</th>
              <th>Out Time</th>
              <th>Total Duration</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php 
          $i=1;
          foreach($employees as $emp):
              $att_stmt = $obj_admin->db->prepare(
                  "SELECT * FROM attendance_info WHERE atn_user_id=:uid AND attendance_date=:date"
              );
              $att_stmt->execute([':uid'=>$emp['user_id'], ':date'=>$selected_date]);
              $att = $att_stmt->fetch(PDO::FETCH_ASSOC);
          ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($emp['fullname']) ?></td>
            <td><?= htmlspecialchars($emp['department'] ?? '-') ?></td>
            <td><?= $att['status'] ?? 'Absent' ?></td>
            <td><?= $att['in_time'] ?? '-' ?></td>
            <td><?= $att['out_time'] ?? '-' ?></td>
            <td>
              <?php
              if(!empty($att['total_duration'])){
                  echo $att['total_duration'];
              } elseif(!empty($att['in_time'])){
                  $dteStart = new DateTime($att['in_time']);
                  $dteEnd   = new DateTime($att['out_time'] ?? 'now');
                  $dteDiff  = $dteStart->diff($dteEnd);
                  echo $dteDiff->format("%H:%I:%S");
              } else {
                  echo '-';
              }
              ?>
            </td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="emp_id" value="<?= $emp['user_id'] ?>">
                <input type="hidden" name="date" value="<?= $selected_date ?>">
                <button type="submit" name="mark_leave" class="btn btn-warning btn-xs">Leave</button>
              </form>
                        </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php elseif($leader_id): ?>
        <div class="alert alert-info">No employees found under this leader.</div>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
