<?php
require 'authentication.php';

// role check → only Admin (1) and Manager (3) can access
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 3])) {
    header('Location: index.php');
    exit;
}

$manager_id = $_SESSION['admin_id'];
$user_role  = $_SESSION['user_role'];

$message = '';
$error   = '';

/* ================================
   CREATE TEAM
================================ */
if (isset($_POST['create_team'])) {
    $team_name = trim($_POST['team_name']);
    $leader_id = intval($_POST['leader_id']);

    if ($team_name && $leader_id) {
        try {
            $obj_admin->db->beginTransaction();

            // Insert new team
            $stmt = $obj_admin->db->prepare(
                "INSERT INTO teams (team_name, manager_id, leader_id) VALUES (:n,:m,:l)"
            );
            $stmt->execute([
                ':n' => $team_name,
                ':m' => $manager_id,
                ':l' => $leader_id
            ]);

            // Assign leader under manager/admin
            $update = $obj_admin->db->prepare(
                "UPDATE tbl_admin SET manager_id=:m WHERE user_id=:l"
            );
            $update->execute([
                ':m' => $manager_id,
                ':l' => $leader_id
            ]);

            $obj_admin->db->commit();
            $message = "✅ Team created successfully!";
        } catch (Exception $ex) {
            $obj_admin->db->rollBack();
            $error = "❌ Error creating team: " . $ex->getMessage();
        }
    }
}

/* ================================
   ASSIGN EMPLOYEE
================================ */
if (isset($_POST['assign_employee'])) {
    $employee_id = intval($_POST['employee_id']);
    $team_id     = intval($_POST['team_id']);

    if ($employee_id && $team_id) {
        try {
            $get = $obj_admin->db->prepare("SELECT leader_id FROM teams WHERE team_id=:t");
            $get->execute([':t' => $team_id]);
            $leader_id = $get->fetchColumn();

            if ($leader_id) {
                $stmt = $obj_admin->db->prepare(
                    "UPDATE tbl_admin SET manager_id=:l WHERE user_id=:u AND user_role=2"
                );
                $stmt->execute([
                    ':l' => $leader_id,
                    ':u' => $employee_id
                ]);

                $message = "✅ Employee assigned successfully!";
            } else {
                $error = "❌ Invalid team selected.";
            }
        } catch (Exception $ex) {
            $error = "❌ Error assigning employee: " . $ex->getMessage();
        }
    }
}

/* ================================
   FETCH DATA FOR DROPDOWNS
================================ */
$leaders = $obj_admin->db
    ->query("SELECT user_id, fullname FROM tbl_admin WHERE user_role=4")
    ->fetchAll(PDO::FETCH_ASSOC);

if ($user_role == 1) { // Admin
    $employees = $obj_admin->db
        ->query("SELECT user_id, fullname FROM tbl_admin WHERE user_role=2 
                 AND (manager_id IS NULL OR manager_id=0)")
        ->fetchAll(PDO::FETCH_ASSOC);

    $teams = $obj_admin->db->query("SELECT * FROM teams");
} else { // Manager
    $stmt = $obj_admin->db->prepare("SELECT user_id, fullname FROM tbl_admin 
                                     WHERE user_role=2 
                                     AND (manager_id IS NULL OR manager_id=0)");
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $teams = $obj_admin->db->prepare("SELECT * FROM teams WHERE manager_id=:m");
    $teams->execute([':m' => $manager_id]);
}

include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">

      <!-- Alerts -->
      <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Navigation -->
      <ul class="nav nav-tabs nav-justified nav-tabs-custom">
        <li class="active"><a href="manage-team.php">Manage Team</a></li>
        <li><a href="view-teams.php">View Teams</a></li>
      </ul>

      <div class="gap"></div>

      <!-- Create Team Form -->
      <h3>Create New Team</h3>
      <form method="post" class="form-inline  mb-3">
        <input type="text" name="team_name" class="form-control input-custom btn btn-info"
               placeholder="Team Name" required>
        <select name="leader_id" class="form-control input-custom btn btn-info" required>
          <option value="">Select Team Leader</option>
          <?php foreach ($leaders as $l): ?>
            <option value="<?= $l['user_id'] ?>"><?= htmlspecialchars($l['fullname']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="create_team" class="btn btn-primary btn-sm">Create</button>
      </form>

      <hr>

      <!-- Assign Employee Form -->
      <h3>Assign Employee to Team</h3>
      <form method="post" class="form-inline mb-3">
        <select name="employee_id" class="form-control input-custom btn btn-info" required>
          <option value="">Select Employee</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= $e['user_id'] ?>"><?= htmlspecialchars($e['fullname']) ?></option>
          <?php endforeach; ?>
        </select>

        <select name="team_id" class="form-control input-custom btn btn-info" required>
          <option value="">Select Team</option>
          <?php foreach ($teams as $t): ?>
            <option value="<?= $t['team_id'] ?>"><?= htmlspecialchars($t['team_name']) ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit" name="assign_employee" class="btn btn-success btn-sm">Assign</button>
      </form>

    </div>
  </div>
</div>

<?php include("include/footer.php"); ?>
