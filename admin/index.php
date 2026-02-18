       
<?php 
require ('inc/essentials.php');
require ('inc/db_config.php');

    session_start();
    if((isset($_SESSION['adminLogin']) && $_SESSION ['adminLogin']==true )){
      redirect('dashboard.php');

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login</title>
    <?php require('inc/link.php'); ?>
    <style>
      div.login-form{
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        width: 400px;
      }

    </style>


</head>
<body class="bg-light">
    
<!--admin login form-->

  <div class="login-form text-center rounded bg-white shadow overflow-hidden">
    <form method="POST" >
        <h4 class="bg-dark text-white py-3">ADMIN LOGIN</h4>
        <div class="p-4">
            <div class="mb-3">
                    <input name="admin_name" required type="text" class="form-control shadow-none text-center" placeholder="Admin Name">
            </div>
            <div class="mb-4">
                    <input name="admin_pass" required  type="password" class="form-control shadow-none text-center" placeholder="password">
            </div>
            <button name="login" type="submit" class="btn text-white custom-bg  shadow-none">LOG IN</button>
        </div>
    </form>
  </div>

<?php 


if(isset($_POST['login'])) {
  $frm_data = filteration($_POST);

  // Modify query to check both admin_name and user_email
  $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=? OR `user_email`=?";
  $values = [$frm_data['admin_name'], $frm_data['admin_name']]; // Use admin_name for both fields

  $res = select($query, $values, "ss"); // 'ss' for two string parameters
  if ($res->num_rows == 1) {
     $row = mysqli_fetch_assoc($res);
     
     // Check if the password matches
     if (password_verify($frm_data['admin_pass'], $row['admin_pass'])) {
        $_SESSION['adminLogin'] = true;
        $_SESSION['adminId'] = $row['sr_no'];
        redirect('dashboard.php');
     } else {
        alert('error', 'Login Failed - Invalid Credentials');
     }
  } else {
     alert('error', 'Login Failed - Invalid Credentials');
  }
}




?>

<?php require('inc/script.php'); ?>
</body>
</html>