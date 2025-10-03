<?php
require 'authentication.php';

// only admin, teamleader or managers can access
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 3, 4])) {
    header('Location:index.php');
    exit;
}

$manager_id = $_SESSION['admin_id'];
$user_role  = $_SESSION['user_role'];

// Admin -> sab teams dekh sakta hai
if ($user_role == 1) {
    $teams = $obj_admin->db->prepare("
        SELECT t.*, a.fullname, a.user_role 
        FROM teams t
        LEFT JOIN tbl_admin a ON t.manager_id=a.user_id
    ");
    $teams->execute();
}
// Manager -> apne banaye huye + Admin ke banaye teams jahan leader/employee us manager ke under ho
elseif ($user_role == 3) {
    $teams = $obj_admin->db->prepare("
        SELECT DISTINCT t.*, a.fullname, a.user_role 
        FROM teams t
        LEFT JOIN tbl_admin a ON t.manager_id=a.user_id
        LEFT JOIN tbl_admin l ON t.leader_id=l.user_id
        LEFT JOIN tbl_admin e ON e.manager_id=l.user_id
        WHERE t.manager_id=:m OR a.user_role=1
    ");
    $teams->execute([':m' => $manager_id]);
}
// Team Leader -> sirf apni team
else {
    $teams = $obj_admin->db->prepare("
        SELECT t.*, a.fullname, a.user_role 
        FROM teams t
        LEFT JOIN tbl_admin a ON t.manager_id=a.user_id
        WHERE t.leader_id=:m
    ");
    $teams->execute([':m' => $manager_id]);
}

include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <!-- Navigation Tabs -->
      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li><a href="manage-team.php">Manage Team</a></li>
        <li class="active"><a href="view-teams.php">View Teams</a></li>
      </ul>

      <div class="gap"></div>

      <h3>All Teams</h3>

      <div class="table-responsive">
        <table class="table table-condensed table-custom table-hover">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Team Name</th>
              <th>Leader</th>
              <th>Created By</th>
              <th>Employees</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if ($teams->rowCount() > 0):
                $sn = 1;
                while ($t = $teams->fetch(PDO::FETCH_ASSOC)):

                    // get leader name
                    $leader = $obj_admin->db->prepare("SELECT fullname FROM tbl_admin WHERE user_id=:id");
                    $leader->execute([':id' => $t['leader_id']]);
                    $leader_name = $leader->fetchColumn();

                    // created by
                    $creator = ($t['user_role']==1) ? "Admin" : $t['fullname'];
            ?>
            <tr>
              <td><?= $sn++ ?></td>
              <td><?= htmlspecialchars($t['team_name']) ?></td>
              <td><?= htmlspecialchars($leader_name ?: 'No Leader') ?></td>
              <td><?= htmlspecialchars($creator) ?></td>
              <td class="text-center">
                <a href="view-team-employees.php?leader_id=<?= $t['leader_id'] ?>&team_name=<?= urlencode($t['team_name']) ?>" 
                   class="btn btn-info btn-sm">
                  View Employees
                </a>
              </td>
              <td>
                <a href="manage-attendance.php?leader_id=<?= $t['leader_id'] ?>" class="btn btn-success btn-sm">
                  Attendance
                </a>
              </td>
            </tr>
            <?php 
                endwhile;
            else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">No Teams Found</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
