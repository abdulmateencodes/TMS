<?php
require 'authentication.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id   = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

if (!$user_id || !in_array($user_role, [2, 4])) {
    // Only Employee(2) and Team Leader(4) can view
    header('Location: index.php');
    exit;
}

$page_name = "Team-Members";
include("include/sidebar.php");
?>

<div class="row">
  <div class="col-md-12">
    <div class="well well-custom">
      <h3 class="text-center">My Team Members</h3>
      <div class="gap"></div>

      <div class="table-responsive">
        <table class="table table-condensed table-custom table-hover">
          <thead>
            <tr>
              <th>Serial</th>
              <th>Employee Name</th>
              <th>Email</th>
              <th>Department</th>
              <th>Role</th>
              <th>Team Leader</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($user_role == 4) {
                // Team Leader: fetch only employees under this leader
                $sql = "SELECT e.user_id, e.fullname, e.email, e.department, e.user_role,
                               m.fullname AS manager_name
                        FROM tbl_admin e
                        LEFT JOIN tbl_admin m ON e.manager_id = m.user_id
                        WHERE e.manager_id = :id
                        ORDER BY e.fullname";
                $stmt = $obj_admin->db->prepare($sql);
                $stmt->execute([':id' => $user_id]);
            } else {
                // Employee: fetch only themselves + their leader name
                $sql = "SELECT e.user_id, e.fullname, e.email, e.department, e.user_role,
                               m.fullname AS manager_name
                        FROM tbl_admin e
                        LEFT JOIN tbl_admin m ON e.manager_id = m.user_id
                        WHERE e.user_id = :id";
                $stmt = $obj_admin->db->prepare($sql);
                $stmt->execute([':id' => $user_id]);
            }

            $serial = 1;
            if ($stmt->rowCount() == 0) {
                echo '<tr><td colspan="7" class="text-center">No data found.</td></tr>';
            }

            while ($member = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $role_name = $member['user_role'] == 2 ? "Employee" :
                             ($member['user_role'] == 4 ? "Team Leader" : "Other");
                echo "<tr>";
                echo "<td>" . $serial++ . "</td>";
                echo "<td>" . htmlspecialchars($member['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($member['email']) . "</td>";
                echo "<td>" . htmlspecialchars($member['department'] ?? '-') . "</td>";
                echo "<td>" . $role_name . "</td>";
                echo "<td>" . htmlspecialchars($member['manager_name'] ?? '-') . "</td>";
                echo "<td>
                        <a href='team-tasks.php?user_id={$member['user_id']}' class='btn btn-xs btn-primary'>
                          <span class='glyphicon glyphicon-tasks'></span> Tasks
                        </a>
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

<?php include("include/footer.php"); ?>
