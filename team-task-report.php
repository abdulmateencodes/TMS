<?php
require_once 'authentication.php';
require_once './classes/admin_class.php'; // use require_once so it’s not loaded twice

session_start();
$page_name = "Team-Tasks";

// Auth check
$user_id      = $_SESSION['admin_id'] ?? null;
$security_key = $_SESSION['security_key'] ?? null;
$user_role    = $_SESSION['user_role'] ?? null;

if (!$user_id || !$security_key) {
    header('Location: index.php'); 
    exit;
}

// Only manager (3) or team leader (4) allowed
if (!in_array($user_role, [3, 4])) {
    header('Location: task-info.php'); 
    exit;
}

// Create Admin_Class instance
$obj_admin = new Admin_Class();

// Fetch team members assigned under this manager/team leader
$sql = "SELECT * FROM tbl_admin WHERE manager_id = :id ORDER BY fullname ASC";
$stmt = $obj_admin->db->prepare($sql);
$stmt->execute([':id' => $user_id]);
$team_members = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("include/sidebar.php");
?>

<!-- Assign Task Modal (only for manager role 3) -->
<?php if($user_role == 3){ ?>
<div class="modal fade" id="assignTaskModal" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-0">
      <div class="modal-header rounded-0">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title text-center">Assign New Task</h2>
      </div>
      <div class="modal-body rounded-0">
        <form action="assign-task.php" method="post" autocomplete="off">
          <div class="form-group">
            <label>Task Title</label>
            <input type="text" name="task_title" class="form-control rounded-0" required>
          </div>
          <div class="form-group">
            <label>Task Description</label>
            <textarea name="task_description" class="form-control rounded-0" rows="4" required></textarea>
          </div>
          <div class="form-group">
            <label>Start Time</label>
            <input type="text" name="t_start_time" id="t_start_time" class="form-control rounded-0" required>
          </div>
          <div class="form-group">
            <label>End Time</label>
            <input type="text" name="t_end_time" id="t_end_time" class="form-control rounded-0" required>
          </div>
          <div class="form-group">
            <label>Assign To</label>
            <select name="assign_to" class="form-control rounded-0" required>
              <option value="">Select Employee</option>
              <?php foreach($team_members as $member){ ?>
                <option value="<?= $member['user_id'] ?>"><?= htmlspecialchars($member['fullname']) ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group text-center">
            <button type="submit" class="btn btn-primary rounded-0 btn-sm">Assign Task</button>
            <button type="button" class="btn btn-default rounded-0 btn-sm" data-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php } ?>

<div class="main">
  <div class="row">
    <div class="col-md-12">
      <div class="well well-custom rounded-0">
        <div class="row mb-3">
          <div class="col-md-6">
            <?php if($user_role == 3){ ?>
              <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#assignTaskModal">
                Assign New Task
              </button>
            <?php } ?>
          </div>
        </div>

        <center><h3 class="mt-3">Team Task Report</h3></center>
        <hr>

        <div class="table-responsive">
          <table class="table table-condensed table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Employee Name</th>
                <th>Task Title</th>
                <th>Description</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $serial = 1;
            foreach ($team_members as $member) {
                $task_sql = "SELECT * FROM task_info WHERE t_user_id = :uid ORDER BY t_start_time DESC";
                $task_stmt = $obj_admin->db->prepare($task_sql);
                $task_stmt->execute([':uid' => $member['user_id']]);
                $tasks = $task_stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($tasks) == 0) {
                    echo "<tr>
                            <td>{$serial}</td>
                            <td>".htmlspecialchars($member['fullname'])."</td>
                            <td colspan='5' class='text-center'>No tasks assigned</td>
                          </tr>";
                    $serial++;
                } else {
                    foreach ($tasks as $task) {
                        $status_text = [
                            '0'=>'<span class="badge badge-secondary">Incomplete</span>',
                            '1'=>'<span class="badge badge-warning">In Progress</span>',
                            '2'=>'<span class="badge badge-success">Completed</span>'
                        ];
                        echo "<tr>
                                <td>{$serial}</td>
                                <td>".htmlspecialchars($member['fullname'])."</td>
                                <td>".htmlspecialchars($task['t_title'])."</td>
                                <td>".htmlspecialchars($task['t_description'])."</td>
                                <td>".htmlspecialchars($task['t_start_time'])."</td>
                                <td>".htmlspecialchars($task['t_end_time'])."</td>
                                <td>".$status_text[$task['status']]."</td>
                              </tr>";
                        $serial++;
                    }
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

<!-- Flatpickr for date/time picker -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr('#t_start_time', { enableTime: true, dateFormat: "Y-m-d H:i" });
flatpickr('#t_end_time', { enableTime: true, dateFormat: "Y-m-d H:i" });
</script>
