<?php
require 'authentication.php'; // check login

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id   = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

if (!$user_id || $user_role != 4) { // only Team Leader
    header('Location: index.php');
    exit;
}

$page_name = "Team-Tasks";
include("include/sidebar.php");

// Handle task delete
if (isset($_GET['delete_task']) && isset($_GET['task_id'])) {
    $task_id = intval($_GET['task_id']);
    $del_sql = "DELETE FROM task_info WHERE task_id = :id";
    $del_stmt = $obj_admin->db->prepare($del_sql);
    $del_stmt->execute([':id' => $task_id]);
    $_SESSION['msg'] = "Task deleted successfully!";
    header('Location: team-tasks.php');
    exit;
}
?>

<div class="row">
  <div class="col-md-12">
    <div class="row">
      <div class="well well-custom">

        <?php if (isset($_SESSION['msg'])): ?>
          <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
        <?php endif; ?>

        <h3 class="text-center">Team Tasks</h3>


        <div class="gap"></div>

        <div class="table-responsive">
          <table class="table table-condensed table-custom">
            <thead>
              <tr>
                <th>Serial</th>
                <th>Employee Name</th>
                <th>Task Title</th>
                <th>Description</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Status</th>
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
                  echo '<tr><td colspan="8" class="text-center">No team members found.</td></tr>';
              }

              while ($member = $team_stmt->fetch(PDO::FETCH_ASSOC)) {
                  $tasks_sql = "SELECT * FROM task_info WHERE t_user_id = :user_id ORDER BY t_start_time DESC";
                  $tasks_stmt = $obj_admin->db->prepare($tasks_sql);
                  $tasks_stmt->execute([':user_id' => $member['user_id']]);

                  while ($task = $tasks_stmt->fetch(PDO::FETCH_ASSOC)) {
                      $status_text = $task['status'] == 0 ? "Incomplete" : ($task['status'] == 1 ? "In Progress" : "Complete");
                      echo "<tr>";
                      echo "<td>" . $serial++ . "</td>";
                      echo "<td>" . htmlspecialchars($member['fullname']) . "</td>";
                      echo "<td>" . htmlspecialchars($task['t_title']) . "</td>";
                      echo "<td>" . htmlspecialchars($task['t_description']) . "</td>";
                      echo "<td>" . htmlspecialchars($task['t_start_time']) . "</td>";
                      echo "<td>" . htmlspecialchars($task['t_end_time']) . "</td>";
                      echo "<td>" . $status_text . "</td>";
                      echo "<td>
                              <a href='update-task.php?task_id={$task['task_id']}' class='btn btn-xs btn-primary' title='Edit'>
                                <span class='glyphicon glyphicon-edit'></span>
                              </a>
                              <a href='?delete_task=1&task_id={$task['task_id']}' class='btn btn-xs btn-danger' title='Delete' onclick='return confirm(\"Are you sure you want to delete this task?\");'>
                                <span class='glyphicon glyphicon-trash'></span>
                              </a>
                            </td>";
                      echo "</tr>";
                  }
              }
              ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
