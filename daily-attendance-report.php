<?php 
require 'authentication.php'; 

if(session_status() === PHP_SESSION_NONE) session_start();

$user_id   = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

if (!$user_id) {
    header('Location: index.php');
    exit;
}

$page_name = "Daily-Attendance-Report";
include("include/sidebar.php");

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom rounded-0">
      <div class="gap"></div>

      <div class="row">
        <div class="col-md-4">
            <input type="date" id="date" value="<?= $date ?>" class="form-control rounded-0">
        </div>
        <div class="col-md-4">
              <button class="btn btn-primary btn-sm btn-menu" type="button" id="filter">
                <i class="glyphicon glyphicon-filter"></i> Filter
              </button>
              <button class="btn btn-success btn-sm btn-menu" type="button" id="print">
                <i class="glyphicon glyphicon-print"></i> Print
              </button>
        </div>
      </div>

      <center><h3>Daily Attendance Report</h3></center>
      <div class="gap"></div>

      <div class="table-responsive" id="printout">
        <table class="table table-codensed table-custom table-hover">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Name</th>
              <th>Department</th>
              <th>In Time</th>
              <th>Out Time</th>
              <th>Total Duration</th>
              <?php if($user_role == 3 || $user_role == 1): // Manager/Admin ?>
              <th>Team Report</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
          <?php 
          $serial = 1;

          // Role based SQL
          if($user_role == 1){ // Admin sees all
              $sql = "SELECT a.*, b.fullname, b.department, b.user_role
                      FROM attendance_info a
                      LEFT JOIN tbl_admin b ON a.atn_user_id = b.user_id
                      WHERE DATE(a.in_time) = :dt OR DATE(a.out_time) = :dt
                      ORDER BY a.aten_id DESC";
              $stmt = $obj_admin->db->prepare($sql);
              $stmt->execute([':dt'=>$date]);
          } elseif($user_role == 3){ // Manager sees own team
              $sql = "SELECT a.*, b.fullname, b.department, b.user_role
                      FROM attendance_info a
                      LEFT JOIN tbl_admin b ON a.atn_user_id = b.user_id
                      WHERE b.manager_id = :mid AND (DATE(a.in_time)=:dt OR DATE(a.out_time)=:dt)
                      ORDER BY a.aten_id DESC";
              $stmt = $obj_admin->db->prepare($sql);
              $stmt->execute([':mid'=>$user_id, ':dt'=>$date]);
          } elseif($user_role == 4){ // Team Leader sees own employees
              $sql = "SELECT a.*, b.fullname, b.department, b.user_role
                      FROM attendance_info a
                      LEFT JOIN tbl_admin b ON a.atn_user_id = b.user_id
                      WHERE b.manager_id = :tlid AND (DATE(a.in_time)=:dt OR DATE(a.out_time)=:dt)
                      ORDER BY a.aten_id DESC";
              $stmt = $obj_admin->db->prepare($sql);
              $stmt->execute([':tlid'=>$user_id, ':dt'=>$date]);
          }

          if($stmt->rowCount()==0){
              echo '<tr><td colspan="7" class="text-center">No Data found</td></tr>';
          } else {
              while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                  echo "<tr>";
                  echo "<td>".$serial++."</td>";
                  echo "<td>".htmlspecialchars($row['fullname'])."</td>";
                  echo "<td>".htmlspecialchars($row['department'] ?? '-')."</td>";
                  echo "<td>".htmlspecialchars($row['in_time'] ?? '-')."</td>";
                  echo "<td>".htmlspecialchars($row['out_time'] ?? '-')."</td>";

                  // Calculate total duration if null
                  if($row['total_duration'] == null && $row['in_time']){
                      $dteStart = new DateTime($row['in_time']);
                      $dteEnd   = new DateTime($row['out_time'] ?? date('Y-m-d H:i:s'));
                      $dteDiff  = $dteStart->diff($dteEnd);
                      echo "<td>".$dteDiff->format("%H:%I:%S")."</td>";
                  } else {
                      echo "<td>".($row['total_duration'] ?? '-')."</td>";
                  }

                  // Team Leader button
                  if($user_role == 1 || $user_role == 3){
                      if($row['user_role']==4){ // Only show for team leaders
                          echo "<td><a href='daily-attendance-report.php?team_leader_id=".$row['atn_user_id']."&date=$date' class='btn btn-sm btn-info'>View Team</a></td>";
                      } else {
                          echo "<td>-</td>";
                      }
                  }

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

<script type="text/javascript">
$(function(){
    $('#filter').click(function(){
        location.href="./daily-attendance-report.php?date="+$('#date').val();
    });
    $('#print').click(function(){
        var printContent = document.getElementById('printout').innerHTML;
        var win = window.open('', '', 'height=700,width=900');
        win.document.write('<html><head><title>Daily Attendance Report</title>');
        win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">');
        win.document.write('</head><body>');
        win.document.write(printContent);
        win.document.write('</body></html>');
        win.document.close();
        win.print();
    });
});
</script>

<?php include("include/footer.php"); ?>
