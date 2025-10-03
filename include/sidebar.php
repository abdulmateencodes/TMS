<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_name = $page_name ?? '';
$user_role = $_SESSION['user_role'] ?? null;
$user_name = $_SESSION['name'] ?? 'User';

function getRoleName($role_id) {
    switch ($role_id) {
        case 1:
            return "Admin";
        case 2:
            return "Employee";
        case 3:
            return "Manager";
        case 4:
            return "Team Leader";
        default:
            return "User";
    }
}

$user_role_name = getRoleName($user_role);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Employee Task Management System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="./assets/css/bootstrap.theme.min.css">
  <link rel="stylesheet" href="./assets/bootstrap-datepicker/css/datepicker.css">
  <link rel="stylesheet" href="./assets/bootstrap-datepicker/css/datepicker-custom.css">
  <link rel="stylesheet" href="./assets/css/custom.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script src="./assets/js/jquery.min.js"></script>
  <script src="./assets/js/bootstrap.min.js"></script>
  <script src="./assets/js/custom.js"></script>
  <script src="./assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
  <script src="./assets/bootstrap-datepicker/js/datepicker-custom.js"></script>
  <script type="text/javascript">
    function check_delete() {
      return confirm('Are you sure you want to delete this?');
    }

    function confirm_logout(user_role_name) {
      return confirm("Are you sure you want to logout, " + user_role_name + " Panel?");
    }
  </script>
</head>
<body>

<nav class="navbar navbar-inverse sidebar navbar-fixed-top" role="navigation">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="task-info.php">
        <span style="color: #5bcad9; font-weight: bold;">TMS</span>
      </a>
    </div>

    <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
      <ul class="nav navbar-nav navbar-nav-custom">

        <?php if ($user_role == 1): // ADMIN ?>
          <li <?php if($page_name == "Task_Info"){echo "class='active'";} ?>>
            <a href="task-info.php">Task Management
              <span class="glyphicon glyphicon-tasks pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Attendance"){echo "class='active'";} ?>>
            <a href="attendance-info.php">Attendance
              <span class="glyphicon glyphicon-calendar pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Admin"){echo "class='active'";} ?>>
            <a href="manage-admin.php">Administration
              <span class="glyphicon glyphicon-user pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Daily-Task-Report"){echo "class='active'";} ?>>
            <a href="daily-task-report.php">Task Report
              <i class="fa-solid fa-file-lines pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>
          <li <?php if($page_name == "Manage-Team"){echo "class='active'";} ?>>
            <a href="manage-team.php">Manage Team
              <span class="glyphicon glyphicon-user pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "View-Teams"){echo "class='active'";} ?>>
            <a href="view-teams.php">View Teams
              <span class="glyphicon glyphicon-list pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Daily-Attendance-Report"){echo "class='active'";} ?>>
            <a href="daily-attendance-report.php">Attendance Report
              <i class="fa-solid fa-calendar-check pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>
          <li <?php if($page_name == "Profile"){echo "class='active'";} ?>>
            <a href="view-profile.php">My Profile
              <i class="fa-solid fa-id-card pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>

        <?php elseif ($user_role == 2): // EMPLOYEE ?>
          <li <?php if($page_name == "Task_Info"){echo "class='active'";} ?>>
            <a href="task-info.php">My Tasks
              <span class="glyphicon glyphicon-tasks pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Attendance"){echo "class='active'";} ?>>
            <a href="attendance-info.php">My Attendance
              <span class="glyphicon glyphicon-calendar pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Profile"){echo "class='active'";} ?>>
            <a href="view-profile.php">My Profile
              <i class="fa-solid fa-id-card pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>

        <?php elseif ($user_role == 3): // MANAGER ?>
          <li <?php if($page_name == "Task_Info"){echo "class='active'";} ?>>
            <a href="task-info.php">Assign Task
              <span class="glyphicon glyphicon-tasks pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Manage-Team"){echo "class='active'";} ?>>
            <a href="manage-team.php">Manage Team
              <span class="glyphicon glyphicon-user pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "View-Teams"){echo "class='active'";} ?>>
            <a href="view-teams.php">View Teams
              <span class="glyphicon glyphicon-list pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Manage-Attendance"){echo "class='active'";} ?>>
            <a href="manage-attendance.php">Manage Attendance
              <span class="glyphicon glyphicon-check pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "My-Attendance"){echo "class='active'";} ?>>
            <a href="attendance-info.php">My Attendance
              <span class="glyphicon glyphicon-calendar pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Profile"){echo "class='active'";} ?>>
            <a href="view-profile.php">My Profile
              <i class="fa-solid fa-id-card pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>

        <?php elseif ($user_role == 4): // TEAM LEADER ?>
          <li <?php if($page_name == "Team-Tasks"){echo "class='active'";} ?>>
            <a href="team-tasks.php">Team Tasks
              <span class="glyphicon glyphicon-tasks pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Team-Attendance"){echo "class='active'";} ?>>
            <a href="team-attendance.php">Team Attendance
              <span class="glyphicon glyphicon-calendar pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "View-Team-Employees"){echo "class='active'";} ?>>
            <a href="view-team-employees.php">Team Employees
              <span class="glyphicon glyphicon-user pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Team-Members"){echo "class='active'";} ?>>
            <a href="team-members.php">Team Members
              <span class="glyphicon glyphicon-th-list pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "My-Attendance"){echo "class='active'";} ?>>
            <a href="attendance-info.php">My Attendance
              <span class="glyphicon glyphicon-calendar pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
            </a>
          </li>
          <li <?php if($page_name == "Profile"){echo "class='active'";} ?>>
            <a href="view-profile.php">My Profile
              <i class="fa-solid fa-id-card pull-right" style="color:#5bcad9;"></i>
            </a>
          </li>
        <?php endif; ?>

        <li>
          <a href="?logout=logout" onclick="return confirm_logout('<?php echo htmlspecialchars($user_role_name); ?>')">
            Logout
            <span class="glyphicon glyphicon-log-out pull-right hidden-xs showopacity" style="color:#5bcad9;"></span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="main">
<!-- Main content starts here -->  
