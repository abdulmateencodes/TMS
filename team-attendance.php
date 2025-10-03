<?php
require 'authentication.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id   = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

if (!$user_id || $user_role != 4) { // Only Team Leader
    header('Location: index.php');
    exit;
}

$page_name = "Team-Attendance";
include("include/sidebar.php");

// Handle attendance delete
if (isset($_GET['delete_att']) && isset($_GET['atn_id'])) {
    $atn_id = intval($_GET['atn_id']);
    $del_sql = "DELETE FROM attendance_info WHERE aten_id = :id";
    $del_stmt = $obj_admin->db->prepare($del_sql);
    $del_stmt->execute([':id' => $atn_id]);
    $_SESSION['msg'] = "Attendance deleted successfully!";
    header('Location: team-attendance.php');
    exit;
}
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
      <?php endif; ?>

      <h3 class="text-center">Team Attendance</h3>
      <div class="gap"></div>

      <div class="table-responsive">
        <table class="table table-condensed table-custom table-hover">
          <thead>
            <tr>
              <th>Serial</th>
              <th>Employee Name</th>
              <th>Department</th>
              <th>In Time</th>
              <th>Out Time</th>
              <th>Total Duration</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $team_sql = "SELECT * FROM tbl_admin WHERE manager_id = :team_leader_id";
            $team_stmt = $obj_admin->db->prepare($team_sql);
            $team_stmt->execute([':team_leader_id' => $user_id]);
            $serial = 1;

            if ($team_stmt->rowCount() == 0) {
                echo '<tr><td colspan="7" class="text-center">No team members found.</td></tr>';
            }

            while ($member = $team_stmt->fetch(PDO::FETCH_ASSOC)) {
                $att_sql = "SELECT * FROM attendance_info WHERE atn_user_id = :user_id ORDER BY in_time DESC LIMIT 1";
                $att_stmt = $obj_admin->db->prepare($att_sql);
                $att_stmt->execute([':user_id' => $member['user_id']]);
                $att = $att_stmt->fetch(PDO::FETCH_ASSOC);

                echo "<tr>";
                echo "<td>" . $serial++ . "</td>";
                echo "<td>" . htmlspecialchars($member['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($member['department'] ?? '-') . "</td>";
                echo "<td>" . htmlspecialchars($att['in_time'] ?? '-') . "</td>";
                echo "<td>" . htmlspecialchars($att['out_time'] ?? '-') . "</td>";
                echo "<td>" . htmlspecialchars($att['total_duration'] ?? '-') . "</td>";

                // Action buttons
                echo "<td>

                        <button class='btn btn-xs btn-warning mark-status' data-id='{$member['user_id']}' data-status='leave' ".(($att['total_duration']??'')=='Leave'?'disabled':'').">Leave</button>
                        <a href='?delete_att=1&atn_id=".($att['aten_id']??0)."' class='btn btn-xs btn-danger' title='Delete' onclick='return confirm(\"Are you sure you want to delete this attendance record?\");'><span class='glyphicon glyphicon-trash'></span></a>
                      </td>";
                echo "</tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('.mark-status').click(function(){
        var emp_id = $(this).data('id');
        var status = $(this).data('status');
        var button = $(this);

        $.ajax({
            url: 'update-attendance-status.php',
            method: 'POST',
            data: {emp_id: emp_id, status: status},
            dataType: 'json',
            success: function(response){
                if(response.success){
                    alert('Attendance updated successfully!');
                    location.reload(); // Reload page to reflect changes
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(){
                alert('AJAX error occurred!');
            }
        });
    });
});
</script>

<?php include("include/footer.php"); ?>
