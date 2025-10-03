<?php
require 'authentication.php';

// allow only Admin (1) and Manager (3)
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 3])) {
    header('Location:index.php');
    exit;
}

$manager_id = $_SESSION['admin_id'];
$user_role  = $_SESSION['user_role'];

$leader_id  = isset($_GET['leader_id']) ? intval($_GET['leader_id']) : 0;
$team_name  = isset($_GET['team_name']) ? urldecode($_GET['team_name']) : 'Team';

// fetch employees under this leader
$employees = [];
if ($leader_id > 0) {
    $stmt = $obj_admin->db->prepare(
        "SELECT user_id, fullname, department, user_role 
         FROM tbl_admin 
         WHERE manager_id=:l AND user_role=2"
    );
    $stmt->execute([':l'=>$leader_id]);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// role mapping
function getUserRoleName($role_id){
    switch($role_id){
        case 1: return "Admin";
        case 3: return "Manager";
        case 4: return "TeamLeader";
        case 2: return "Employee";
        default: return "Unknown";
    }
}

$page_name="View-Team-Employees";
include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li><a href="manage-team.php">Manage Team</a></li>
        <li><a href="view-teams.php">View Teams</a></li>
        <li class="active"><a href="#">Employees in <?= htmlspecialchars($team_name) ?></a></li>
      </ul>

      <div class="gap"></div>

      <h3>Employees under <?= htmlspecialchars($team_name) ?></h3>

      <div class="table-responsive">
        <table class="table table-condensed table-custom table-hover">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Name</th>
              <th>Department</th>
              <th>In Time</th>
              <th>Out Time</th>
              <th>Total Duration</th>
              <th>Role</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($employees):
                $serial = 1;
                foreach ($employees as $emp):

                    // fetch latest attendance
                    $att_stmt = $obj_admin->db->prepare(
                        "SELECT * FROM attendance_info WHERE atn_user_id=:uid ORDER BY aten_id DESC LIMIT 1"
                    );
                    $att_stmt->execute([':uid'=>$emp['user_id']]);
                    $attendance = $att_stmt->fetch(PDO::FETCH_ASSOC);
            ?>
            <tr>
              <td><?= $serial++ ?></td>
              <td><?= htmlspecialchars($emp['fullname']) ?></td>
              <td><?= htmlspecialchars($emp['department'] ?? '-') ?></td>
              <td><?= $attendance['in_time'] ?? '-' ?></td>
              <td><?= $attendance['out_time'] ?? '-' ?></td>
              <td>
                <?php
                if(!empty($attendance['total_duration'])){
                    echo $attendance['total_duration'];
                } elseif(!empty($attendance['in_time'])){
                    $dteStart = new DateTime($attendance['in_time']);
                    $dteEnd   = new DateTime('now');
                    $dteDiff  = $dteStart->diff($dteEnd);
                    echo $dteDiff->format("%H:%I:%S");
                } else {
                    echo '-';
                }
                ?>
              </td>
              <td><?= getUserRoleName($emp['user_role']) ?></td>
              <td>
                <?php if(empty($attendance['out_time'])): ?>
                  <form method="post" action="manage-attendance.php" style="display:inline;">
                      <input type="hidden" name="employee_id" value="<?= $emp['user_id'] ?>">
                      <button type="submit" name="add_punch_out" class="btn btn-danger btn-xs rounded">Clock Out</button>
                  </form>
                <?php else: ?>
                  <a href="edit-attendance.php?emp_id=<?= $emp['user_id'] ?>" class="btn btn-info btn-xs">Edit</a>
                <?php endif; ?>
              </td>
            </tr>
            <?php
                endforeach;
            else:
            ?>
            <tr>
              <td colspan="8" class="text-center text-muted">No Employees Found</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    

    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
