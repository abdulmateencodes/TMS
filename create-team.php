<?php
require 'authentication.php';

if ($_SESSION['user_role'] != 2) { // only manager
  header('Location:index.php'); exit;
}

if (isset($_POST['create_team'])) {
    $team_name = $_POST['team_name'];
    $leader_id = $_POST['leader_id']; // select from existing team leaders
    $stmt = $obj_admin->db->prepare("INSERT INTO teams (team_name, manager_id, leader_id) VALUES (:n,:m,:l)");
    $stmt->execute([':n'=>$team_name, ':m'=>$_SESSION['admin_id'], ':l'=>$leader_id]);
    echo "<div class='alert alert-success'>Team Created!</div>";
}

// fetch available team leaders for dropdown
$leaders = $obj_admin->db->query("SELECT user_id,fullname FROM tbl_admin WHERE user_role=3")->fetchAll(PDO::FETCH_ASSOC);
?>
<form method="post">
  <label>Team Name</label>
  <input type="text" name="team_name" required>
  <label>Assign Leader</label>
  <select name="leader_id">
    <?php foreach($leaders as $l): ?>
      <option value="<?= $l['user_id']?>"><?= htmlspecialchars($l['fullname'])?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" name="create_team">Create Team</button>
</form>
