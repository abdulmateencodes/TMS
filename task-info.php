<?php
require 'authentication.php'; // admin authentication check 

// auth check
$user_id = $_SESSION['admin_id'];
$user_name = $_SESSION['name'];
$security_key = $_SESSION['security_key'];
if ($user_id == NULL || $security_key == NULL) {
    header('Location: index.php');
    exit();
}

// check role
$user_role = $_SESSION['user_role'];

// delete task
if(isset($_GET['delete_task'])){
  $action_id = $_GET['task_id'];
  $sql = "DELETE FROM task_info WHERE task_id = :id";
  $sent_po = "task-info.php";
  $obj_admin->delete_data_by_this_method($sql,$action_id,$sent_po);
}

// add new task
if(isset($_POST['add_task_post'])){
    // add who assigned
    $_POST['assigned_by_user'] = $user_id;
    $_POST['assigned_by_role'] = $user_role;
    // default status 0 (not started)
    $_POST['status'] = 0;
    $obj_admin->add_new_task($_POST);
}

$page_name="Task_Info";
include("include/sidebar.php");
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Modal for assigning new task -->
<div class="modal fade" id="myModal" role="dialog">
  <div class="modal-dialog add-category-modal">
    <div class="modal-content rounded-0">
      <div class="modal-header rounded-0">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title text-cente">Assign New Task</h2>
      </div>
      <div class="modal-body rounded-0">
        <div class="row">
          <div class="col-md-12">
            <form role="form" action="" method="post" autocomplete="off">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label text-p-reset">Task Title</label>
                  <div class="">
                    <input type="text" name="task_title" placeholder="Task Title" class="form-control rounded-0" required>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Task Description</label>
                  <div class="">
                    <textarea name="task_description" placeholder="Task Description" class="form-control rounded-0" rows="5"></textarea>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Start Time</label>
                  <div class="">
                    <input type="text" name="t_start_time" id="t_start_time" class="form-control rounded-0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">End Time</label>
                  <div class="">
                    <input type="text" name="t_end_time" id="t_end_time" class="form-control rounded-0">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label text-p-reset">Assign To</label>
                  <div class="">
                    <?php 
                      // show all employees and team leaders (role 2 and 4)
                      $sql = "SELECT user_id, fullname, user_role FROM tbl_admin WHERE user_role IN (2,4)";
                      $info = $obj_admin->manage_all_info($sql);   
                    ?>
                    <select class="form-control rounded-0" name="assign_to" required>
                      <option value="">Select User...</option>
                      <?php while($row = $info->fetch(PDO::FETCH_ASSOC)){ ?>
                        <option value="<?php echo $row['user_id']; ?>">
                          <?php 
                            echo htmlspecialchars($row['fullname']); 
                            echo $row['user_role'] == 2 ? " (Employee)" : " (Team Leader)";
                          ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                    <button type="submit" name="add_task_post" class="btn btn-primary rounded-0 btn-sm">Assign Task</button>
                  </div>
                  <div class="col-sm-3">
                    <button type="button" class="btn btn-default rounded-0 btn-sm" data-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </div>
            </form> 
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom rounded-0">
      <div class="gap"></div>
      <div class="row">
        <div class="col-md-8">
          <div class="btn-group">
            <?php if($user_role == 1 || $user_role == 3){ // Admin or Manager ?>
              <button class="btn btn-info btn-menu" data-toggle="modal" data-target="#myModal">Assign New Task</button>
            <?php } ?>
          </div>
        </div>
      </div>
      <center><h3>Task Management Section</h3></center>
      <div class="gap"></div>
      <div class="table-responsive">
        <table class="table table-codensed table-custom">
          <thead>
            <tr>
              <th>#</th>
              <th>Task Title</th>
              <th>Assigned To</th>
              <th>Assigned By</th>
              <th>Start Time</th>
              <th>End Time</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            if($user_role == 1 || $user_role == 3){
              $sql = "SELECT a.*, 
                             b.fullname AS assigned_to_name,
                             b.user_role AS t_user_role,
                             c.fullname AS assigned_by_name,
                             c.user_role AS assigned_by_role
                      FROM task_info a
                      INNER JOIN tbl_admin b ON a.t_user_id = b.user_id
                      LEFT JOIN tbl_admin c ON a.assigned_by_user = c.user_id
                      ORDER BY a.task_id DESC";
            }else{
              $sql = "SELECT a.*, 
                             b.fullname AS assigned_to_name,
                             b.user_role AS t_user_role,
                             c.fullname AS assigned_by_name,
                             c.user_role AS assigned_by_role
                      FROM task_info a
                      INNER JOIN tbl_admin b ON a.t_user_id = b.user_id
                      LEFT JOIN tbl_admin c ON a.assigned_by_user = c.user_id
                      WHERE a.t_user_id = $user_id
                      ORDER BY a.task_id DESC";
            } 
            $info = $obj_admin->manage_all_info($sql);
            $serial  = 1;
            $num_row = $info->rowCount();
            if($num_row==0){
              echo '<tr><td colspan="8">No Data found</td></tr>';
            }
            while($row = $info->fetch(PDO::FETCH_ASSOC)){
          ?>
            <tr>
              <td><?php echo $serial; $serial++; ?></td>
              <td><?php echo htmlspecialchars($row['t_title']); ?></td>
              <td>
                <?php 
                    $assigned_name = htmlspecialchars($row['assigned_to_name']);
                    if($row['t_user_role'] == 2){
                        echo $assigned_name . " (Employee)";
                    } elseif($row['t_user_role'] == 4){
                        echo $assigned_name . " (Team Leader)";
                    } else {
                        echo $assigned_name;
                    }
                ?>
              </td>
              <td>
                <?php 
                  echo $row['assigned_by_name'] ?: '—';
                  if($row['assigned_by_role']==1) echo " (Admin)";
                  elseif($row['assigned_by_role']==3) echo " (Manager)";
                ?>
              </td>
              <td><?php echo $row['t_start_time']; ?></td>
              <td><?php echo $row['t_end_time']; ?></td>
              <td>
                <?php  
                if($row['status'] == 1){
                    echo '<small class="label label-warning px-3">In Progress <span class="glyphicon glyphicon-refresh"></span></small>';
                }elseif($row['status'] == 2){
                    echo '<small class="label label-success px-3">Completed <span class="glyphicon glyphicon-ok"></span></small>';
                }else{
                    echo '<small class="label label-default border px-3">Not Started <span class="glyphicon glyphicon-remove"></span></small>';
                } ?>
              </td>
              <td>
                <a title="Update Task" href="edit-task.php?task_id=<?php echo $row['task_id'];?>"><span class="glyphicon glyphicon-edit"></span></a>&nbsp;&nbsp;
                <a title="View" href="task-details.php?task_id=<?php echo $row['task_id']; ?>"><span class="glyphicon glyphicon-folder-open"></span></a>&nbsp;&nbsp;
                <?php if($user_role == 1 || $user_role == 3){ ?>
                  <a title="Delete" href="?delete_task=delete_task&task_id=<?php echo $row['task_id']; ?>" onclick=" return check_delete();"><span class="glyphicon glyphicon-trash"></span></a>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script type="text/javascript">
  flatpickr('#t_start_time', { enableTime: true });
  flatpickr('#t_end_time', { enableTime: true });
</script>
