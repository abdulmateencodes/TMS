<?php
class Admin_Class
{   
    /* ------------------------- Database Connection Using PDO ---------------------- */
    public function __construct()
    { 
        $host_name='localhost';
        $user_name='root';
        $password='';
        $db_name='etms_db';

        try{
            $connection=new PDO("mysql:host={$host_name}; dbname={$db_name}", $user_name,  $password);
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db = $connection; // connection established
        } catch (PDOException $message ) {
            echo $message->getMessage();
        }
    }

    /* ---------------------- Clean input data ----------------------------------- */
    public function test_form_input_data($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    /* ---------------------- Admin Login Check ----------------------------------- */
    public function admin_login_check($data) {
        $upass = $this->test_form_input_data(md5($data['admin_password']));
        $username = $this->test_form_input_data($data['username']);
        try {
            $stmt = $this->db->prepare("SELECT * FROM tbl_admin WHERE username=:uname AND password=:upass LIMIT 1");
            $stmt->execute(array(':uname'=>$username, ':upass'=>$upass));
            $userRow=$stmt->fetch(PDO::FETCH_ASSOC);
            if($stmt->rowCount() > 0)
            {
                session_start();
                $_SESSION['admin_id'] = $userRow['user_id'];
                $_SESSION['name'] = $userRow['fullname'];
                $_SESSION['security_key'] = 'rewsgf@%^&*nmghjjkh';
                $_SESSION['user_role'] = $userRow['user_role'];
                $_SESSION['temp_password'] = $userRow['temp_password'];

                if($userRow['temp_password'] == null){
                    header('Location: task-info.php');
                } else {
                    header('Location: changePasswordForEmployee.php');
                }
            } else {
                $message = 'Invalid user name or Password';
                return $message;
            }
        } catch(PDOException $e) {
            echo $e->getMessage();
        }   
    }

    /* ---------------------- Update Task Info ----------------------------------- */
    public function update_task_info($data, $task_id, $user_role) {
        $db = $this->db;

        // Only admin can reassign tasks, else keep original user
        $t_user_id = $user_role == 1 ? $data['assign_to'] : $data['assign_to'];

        $sql = "UPDATE task_info SET 
                    t_title = :t_title,
                    t_description = :t_description,
                    t_start_time = :t_start_time,
                    t_end_time = :t_end_time,
                    t_user_id = :t_user_id,
                    status = :status
                WHERE task_id = :task_id";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':t_title'       => $data['task_title'],
            ':t_description' => $data['task_description'],
            ':t_start_time'  => $data['t_start_time'],
            ':t_end_time'    => $data['t_end_time'],
            ':t_user_id'     => $t_user_id,
            ':status'        => $data['status'],
            ':task_id'       => $task_id
        ]);

        $_SESSION['msg'] = "Task updated successfully!";
        header("Location: task-info.php");
        exit();
    }

    /* ---------------------- Change password for employee ------------------------- */
    public function change_password_for_employee($data){
        $password  = $this->test_form_input_data($data['password']);
        $re_password = $this->test_form_input_data($data['re_password']);
        $user_id = $this->test_form_input_data($data['user_id']);
        $final_password = md5($password);
        $temp_password = '';

        if($password == $re_password){
            try{
                $update_user = $this->db->prepare("UPDATE tbl_admin SET password = :x, temp_password = :y WHERE user_id = :id ");
                $update_user->bindparam(':x', $final_password);
                $update_user->bindparam(':y', $temp_password);
                $update_user->bindparam(':id', $user_id);
                $update_user->execute();

                $stmt = $this->db->prepare("SELECT * FROM tbl_admin WHERE user_id=:id LIMIT 1");
                $stmt->execute(array(':id'=>$user_id));
                $userRow=$stmt->fetch(PDO::FETCH_ASSOC);

                if($stmt->rowCount() > 0){
                    session_start();
                    $_SESSION['admin_id'] = $userRow['user_id'];
                    $_SESSION['name'] = $userRow['fullname'];
                    $_SESSION['security_key'] = 'rewsgf@%^&*nmghjjkh';
                    $_SESSION['user_role'] = $userRow['user_role'];
                    $_SESSION['temp_password'] = $userRow['temp_password'];
                    header('Location: task-info.php');
                }
            }catch (PDOException $e) {
                echo $e->getMessage();
            }
        } else {
            $message = 'Sorry !! Password Can not match';
            return $message;
        }
    }

    /* -------------------- Admin Logout ----------------------------------- */
    public function admin_logout() {
        session_start();
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['security_key']);
        unset($_SESSION['user_role']);
        header('Location: index.php');
    }

    /*----------- add_new_user (with department) --------------*/
    public function add_new_user($data){
        $user_fullname  = $this->test_form_input_data($data['em_fullname']);
        $user_username = $this->test_form_input_data($data['em_username']);
        $user_email = $this->test_form_input_data($data['em_email']);
        $user_department = isset($data['department']) ? $this->test_form_input_data($data['department']) : null;
        $temp_password = rand(000000001,10000000);
        $user_password = $this->test_form_input_data(md5($temp_password));
        $user_role = 2;

        try{
            $sqlEmail = "SELECT email FROM tbl_admin WHERE email = '$user_email' ";
            $query_result_for_email = $this->manage_all_info($sqlEmail);
            $total_email = $query_result_for_email->rowCount();

            $sqlUsername = "SELECT username FROM tbl_admin WHERE username = '$user_username' ";
            $query_result_for_username = $this->manage_all_info($sqlUsername);
            $total_username = $query_result_for_username->rowCount();

            if($total_email != 0 && $total_username != 0){
                $message = "Email and Username both are already taken";
                return $message;
            } elseif($total_username != 0){
                $message = "Username Already Taken";
                return $message;
            } elseif($total_email != 0){
                $message = "Email Already Taken";
                return $message;
            } else {
                $add_user = $this->db->prepare("INSERT INTO tbl_admin (fullname, username, email, password, temp_password, user_role, department) VALUES (:x, :y, :z, :a, :b, :c, :d) ");
                $add_user->bindparam(':x', $user_fullname);
                $add_user->bindparam(':y', $user_username);
                $add_user->bindparam(':z', $user_email);
                $add_user->bindparam(':a', $user_password);
                $add_user->bindparam(':b', $temp_password);
                $add_user->bindparam(':c', $user_role);
                $add_user->bindparam(':d', $user_department);
                $add_user->execute();
            }
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* ---------update_user_data (with department) ----------*/
    public function update_user_data($data, $id){
        $user_fullname  = $this->test_form_input_data($data['em_fullname']);
        $user_username = $this->test_form_input_data($data['em_username']);
        $user_email = $this->test_form_input_data($data['em_email']);
        $user_department = isset($data['department']) ? $this->test_form_input_data($data['department']) : null;
        try{
            $update_user = $this->db->prepare("UPDATE tbl_admin SET fullname = :x, username = :y, email = :z, department = :d WHERE user_id = :id ");
            $update_user->bindparam(':x', $user_fullname);
            $update_user->bindparam(':y', $user_username);
            $update_user->bindparam(':z', $user_email);
            $update_user->bindparam(':d', $user_department);
            $update_user->bindparam(':id', $id);
            $update_user->execute();
            $_SESSION['update_user'] = 'update_user';
            header('Location: admin-manage-user.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* ------------update_admin_data (with department)-------------------- */
    public function update_admin_data($data, $id){
        $user_fullname  = $this->test_form_input_data($data['em_fullname']);
        $user_username = $this->test_form_input_data($data['em_username']);
        $user_email = $this->test_form_input_data($data['em_email']);
        $user_department = isset($data['department']) ? $this->test_form_input_data($data['department']) : null;
        try{
            $update_user = $this->db->prepare("UPDATE tbl_admin SET fullname = :x, username = :y, email = :z, department = :d WHERE user_id = :id ");
            $update_user->bindparam(':x', $user_fullname);
            $update_user->bindparam(':y', $user_username);
            $update_user->bindparam(':z', $user_email);
            $update_user->bindparam(':d', $user_department);
            $update_user->bindparam(':id', $id);
            $update_user->execute();
            header('Location: manage-admin.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* ------update_user_password------------------*/
    public function update_user_password($data, $id){
        $employee_password  = $this->test_form_input_data(md5($data['employee_password']));
        try{
            $update_user_password = $this->db->prepare("UPDATE tbl_admin SET password = :x WHERE user_id = :id ");
            $update_user_password->bindparam(':x', $employee_password);
            $update_user_password->bindparam(':id', $id);
            $update_user_password->execute();
            $_SESSION['update_user_pass'] = 'update_user_pass';
            header('Location: admin-manage-user.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* -------------admin_password_change------------*/
    public function admin_password_change($data, $id){
        $admin_old_password  = $this->test_form_input_data(md5($data['admin_old_password']));
        $admin_new_password  = $this->test_form_input_data(md5($data['admin_new_password']));
        $admin_cnew_password  = $this->test_form_input_data(md5($data['admin_cnew_password']));
        $admin_raw_password = $this->test_form_input_data($data['admin_new_password']);
        try{
            $sql = "SELECT * FROM tbl_admin WHERE user_id = '$id' AND password = '$admin_old_password' ";
            $query_result = $this->manage_all_info($sql);
            $total_row = $query_result->rowCount();
            $all_error = '';
            if($total_row == 0){
                $all_error = "Invalid old password";
            }
            if($admin_new_password != $admin_cnew_password ){
                $all_error .= '<br>'."New and Confirm New password do not match";
            }
            $password_length = strlen($admin_raw_password);
            if($password_length < 6){
                $all_error .= '<br>'."Password length must be more then 6 character";
            }
            if(empty($all_error)){
                $update_admin_password = $this->db->prepare("UPDATE tbl_admin SET password = :x WHERE user_id = :id ");
                $update_admin_password->bindparam(':x', $admin_new_password);
                $update_admin_password->bindparam(':id', $id);
                $update_admin_password->execute();
                $_SESSION['update_user_pass'] = 'update_user_pass';
                header('Location: admin-manage-user.php');
            } else {
                return $all_error;
            }
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* =================Task Related===================== */
    public function add_new_task($data){
        $task_title  = $this->test_form_input_data($data['task_title']);
        $task_description = $this->test_form_input_data($data['task_description']);
        $t_start_time = $this->test_form_input_data($data['t_start_time']);
        $t_end_time = $this->test_form_input_data($data['t_end_time']);
        $assign_to = $this->test_form_input_data($data['assign_to']);

        $assigned_by_role = isset($data['assigned_by_role']) ? $this->test_form_input_data($data['assigned_by_role']) : null;
        $assigned_by_user = isset($data['assigned_by_user']) ? $this->test_form_input_data($data['assigned_by_user']) : null;

        try{
            $add_task = $this->db->prepare(
                "INSERT INTO task_info 
                (t_title, t_description, t_start_time, t_end_time, t_user_id, assigned_by_role, assigned_by_user) 
                VALUES (:x, :y, :z, :a, :b, :r, :u)"
            );
            $add_task->bindparam(':x', $task_title);
            $add_task->bindparam(':y', $task_description);
            $add_task->bindparam(':z', $t_start_time);
            $add_task->bindparam(':a', $t_end_time);
            $add_task->bindparam(':b', $assign_to);
            $add_task->bindparam(':r', $assigned_by_role);
            $add_task->bindparam(':u', $assigned_by_user);
            $add_task->execute();
            $_SESSION['Task_msg'] = 'Task Add Successfully';
            header('Location: task-info.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* =================Attendance Related===================== */
    public function add_punch_in($data){
        $date = new DateTime('now', new DateTimeZone('Asia/Manila'));
        $user_id  = $this->test_form_input_data($data['user_id']);
        $punch_in_time = $date->format('Y-m-d H:i:s');
        try{
            $add_attendance = $this->db->prepare("INSERT INTO attendance_info (atn_user_id, in_time) VALUES (:uid, :ptime)");
            $add_attendance->bindparam(':uid', $user_id);
            $add_attendance->bindparam(':ptime', $punch_in_time);
            $add_attendance->execute();
            header('Location: attendance-info.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public function add_punch_out($data){
        $date = new DateTime('now', new DateTimeZone('Asia/Manila'));
        $punch_out_time = $date->format('Y-m-d H:i:s');
        $punch_in_time  = $this->test_form_input_data($data['punch_in_time']);
        $attendance_id  = $this->test_form_input_data($data['aten_id']);

        $dteStart = new DateTime($punch_in_time);
        $dteEnd   = new DateTime($punch_out_time);
        $dteDiff  = $dteStart->diff($dteEnd);
        $total_duration = $dteDiff->format("%H:%I:%S");

        try{
            $update_user = $this->db->prepare("UPDATE attendance_info SET out_time = :x, total_duration = :y WHERE aten_id = :id ");
            $update_user->bindparam(':x', $punch_out_time);
            $update_user->bindparam(':y', $total_duration);
            $update_user->bindparam(':id', $attendance_id);
            $update_user->execute();
            header('Location: attendance-info.php');
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* --------------------delete_data_by_this_method--------------*/
    public function delete_data_by_this_method($sql,$action_id,$sent_po){
        try{
            $delete_data = $this->db->prepare($sql);
            $delete_data->bindparam(':id', $action_id);
            $delete_data->execute();
            header('Location: '.$sent_po);
        }catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* ----------------------manage_all_info--------------------- */
    public function manage_all_info($sql) {
        try{
            $info = $this->db->prepare($sql);
            $info->execute();
            return $info;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    /* ======================== TEAM MANAGEMENT ======================== */

    // Get all team members (role=2)
    public function get_all_team_members(){
        $sql = "SELECT * FROM tbl_admin WHERE user_role = 2 ORDER BY user_id DESC";
        return $this->manage_all_info($sql);
    }

    // Add new team member
    public function add_team_member($data){
        $fullname = $this->test_form_input_data($data['fullname']);
        $username = $this->test_form_input_data($data['username']);
        $email = $this->test_form_input_data($data['email']);
        $department = $this->test_form_input_data($data['department'] ?? '');
        $temp_password = rand(100000,999999);
        $password = md5($temp_password);
        $role = 2;

        // Check for duplicate email or username
        $checkEmail = $this->manage_all_info("SELECT email FROM tbl_admin WHERE email='$email'");
        $checkUsername = $this->manage_all_info("SELECT username FROM tbl_admin WHERE username='$username'");
        if($checkEmail->rowCount() > 0){
            return "Email Already Taken";
        }
        if($checkUsername->rowCount() > 0){
            return "Username Already Taken";
        }

        try{
            $stmt = $this->db->prepare("INSERT INTO tbl_admin (fullname, username, email, password, temp_password, user_role, department) VALUES (:f, :u, :e, :p, :tp, :r, :d)");
            $stmt->bindparam(':f', $fullname);
            $stmt->bindparam(':u', $username);
            $stmt->bindparam(':e', $email);
            $stmt->bindparam(':p', $password);
            $stmt->bindparam(':tp', $temp_password);
            $stmt->bindparam(':r', $role);
            $stmt->bindparam(':d', $department);
            $stmt->execute();
        }catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    // Update team member
    public function update_team_member($data, $id){
        $fullname = $this->test_form_input_data($data['fullname']);
        $username = $this->test_form_input_data($data['username']);
        $email = $this->test_form_input_data($data['email']);
        $department = $this->test_form_input_data($data['department']);
        try{
            $stmt = $this->db->prepare("UPDATE tbl_admin SET fullname=:f, username=:u, email=:e, department=:d WHERE user_id=:id");
            $stmt->bindparam(':f', $fullname);
            $stmt->bindparam(':u', $username);
            $stmt->bindparam(':e', $email);
            $stmt->bindparam(':d', $department);
            $stmt->bindparam(':id', $id);
            $stmt->execute();
        }catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    // Delete team member
    public function delete_team_member($id){
        try{
            $stmt = $this->db->prepare("DELETE FROM tbl_admin WHERE user_id=:id AND user_role=2");
            $stmt->bindparam(':id', $id);
            $stmt->execute();
        }catch(PDOException $e){
            echo $e->getMessage();
        }
    }
}
?>
