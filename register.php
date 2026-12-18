<?php

@include 'config.php';

if(isset($_POST['submit'])){

   $filter_name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $name = mysqli_real_escape_string($conn, $filter_name);
   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);
   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, ($filter_pass));
   $filter_cpass = filter_var($_POST['cpass'], FILTER_SANITIZE_STRING);
   $cpass = mysqli_real_escape_string($conn, ($filter_cpass));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $message[] = 'user already exist!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm password not matched!';
      }else{
         mysqli_query($conn, "INSERT INTO `users`(name, email, password) VALUES('$name', '$email', '$pass')") or die('query failed');
         $message[] = 'registered successfully!';
         header('location:login.php');
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>Register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
         display: flex;
         align-items: center;
         gap: 15px;
         font-size: 15px;
      }

      .message i{
         cursor: pointer;
         color: #333;
      }

   </style>

</head>

<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<div class="form-container">

   <form action="" method="post">

      <h3>Register Now</h3>

      <input type="text"
             name="name"
             placeholder="Enter your username"
             required
             class="box">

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

      <input type="password"
             name="cpass"
             placeholder="Confirm your password"
             required
             class="box">

      <input type="submit"
             name="submit"
             value="Register Now"
             class="btn">

      <p>Already have an account?
         <a href="login.php">Login now</a>
      </p>

   </form>

</div>

</body>
</html>