<?php

@include 'config.php';

session_start();

if(isset($_POST['submit'])){

   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);

   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, $filter_pass);

   $select_users = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){

      $row = mysqli_fetch_assoc($select_users);

      if($row['user_type'] == 'admin'){

         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];

         header('location:admin_page.php');
         exit();

      }elseif($row['user_type'] == 'user'){

         // Logged-in user ID
         $_SESSION['user_id'] = $row['id'];

         // User basic details
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];

         // User additional details
         $_SESSION['user_number'] = $row['number'];
         $_SESSION['user_address'] = $row['address'];
         $_SESSION['user_city'] = $row['city'];
         $_SESSION['user_state'] = $row['state'];

         header('location:home.php');
         exit();

      }else{

         $message[] = 'no user found!';

      }

   }else{

      $message[] = 'incorrect email or password!';

   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>Login</title>

   <style>

      *{
         margin:0;
         padding:0;
         box-sizing:border-box;
         font-family: Arial, sans-serif;
      }

      body{
         background:#f5f5f5;
         min-height:100vh;
         display:flex;
         justify-content:center;
         align-items:center;
      }

      .form-container{
         width:400px;
         background:white;
         padding:30px;
         border-radius:10px;
         box-shadow:0 5px 20px rgba(0,0,0,.15);
      }

      .form-container h3{
         text-align:center;
         font-size:28px;
         margin-bottom:25px;
      }

      .form-container form .box{
         width:100%;
         padding:12px;
         margin:8px 0;
         border:1px solid #aaa;
         border-radius:5px;
         font-size:16px;
      }

      .btn{
         width:100%;
         padding:12px;
         margin-top:15px;
         background:#000;
         color:white;
         border:none;
         border-radius:5px;
         cursor:pointer;
         font-size:16px;
      }

      .btn:hover{
         background:#333;
      }

      .form-container p{
         text-align:center;
         margin-top:15px;
         font-size:15px;
      }

      .form-container p a{
         color:#c000ff;
         text-decoration:none;
      }

      .message{
         position:fixed;
         top:20px;
         right:20px;
         background:#fff;
         padding:15px 20px;
         border-left:5px solid #c000ff;
         box-shadow:0 3px 10px rgba(0,0,0,.2);
      }

   </style>

</head>

<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>

<div class="form-container">

   <form action="" method="post">

      <h3>Login</h3>

      <input type="email"
             name="email"
             placeholder="Enter your email"
             required
             class="box">

      <input type="password"
             name="pass"
             placeholder="Enter your password"
             required
             class="box">

      <input type="submit"
             name="submit"
             value="Login"
             class="btn">

      <p>Don't have an account?
         <a href="register.php">Register now</a>
      </p>

   </form>

</div>

</body>
</html>