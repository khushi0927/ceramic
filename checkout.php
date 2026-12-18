<?php

@include 'config.php';

session_start();

/* Get logged-in user ID */
$user_id = $_SESSION['user_id'] ?? null;

/* If user is not logged in */
if(!$user_id){
   header('location:login.php');
   exit();
}

/* Get logged-in user's details directly from database */
$user_query = mysqli_query(
   $conn,
   "SELECT * FROM users WHERE id = '$user_id'"
) or die('User query failed');

$user_data = mysqli_fetch_assoc($user_query);

/* Default values */
$user_name = $user_data['name'] ?? '';
$user_email = $user_data['email'] ?? '';
$user_number = $user_data['number'] ?? '';
$user_address = $user_data['address'] ?? '';
$user_city = $user_data['city'] ?? '';
$user_state = $user_data['state'] ?? '';

$error_message = '';
$success_message = '';

/* When Order Now is clicked */
if(isset($_POST['order'])){

   $name = mysqli_real_escape_string(
      $conn,
      trim($_POST['name'])
   );

   $number = mysqli_real_escape_string(
      $conn,
      trim($_POST['number'])
   );

   $email = mysqli_real_escape_string(
      $conn,
      trim($_POST['email'])
   );

   $method = mysqli_real_escape_string(
      $conn,
      $_POST['method']
   );

   $flat = mysqli_real_escape_string(
      $conn,
      trim($_POST['flat'])
   );

   $street = mysqli_real_escape_string(
      $conn,
      trim($_POST['street'])
   );

   $city = mysqli_real_escape_string(
      $conn,
      trim($_POST['city'])
   );

   $state = mysqli_real_escape_string(
      $conn,
      trim($_POST['state'])
   );

   $country = mysqli_real_escape_string(
      $conn,
      trim($_POST['country'])
   );

   $pin_code = mysqli_real_escape_string(
      $conn,
      trim($_POST['pin_code'])
   );

   /* Validation */

   if(empty($name) || strlen($name) < 3){

      $error_message = "Please enter a valid name.";

   }
   elseif(!preg_match('/^\d{10}$/', $number)){

      $error_message = "Please enter a valid 10-digit phone number.";

   }
   elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

      $error_message = "Please enter a valid email address.";

   }
   elseif(
      empty($flat) ||
      empty($street) ||
      empty($city) ||
      empty($country) ||
      !preg_match('/^\d{6}$/', $pin_code)
   ){

      $error_message = "Please fill all address fields correctly.";

   }
   else{

      /* Create complete address */

      $address = "flat no. $flat, $street, $city, $state, $country - $pin_code";

      $placed_on = date('d-M-Y');

      /* Cart total */

      $cart_total = 0;
      $cart_products = [];

      $cart_query = mysqli_query(
         $conn,
         "SELECT * FROM cart WHERE user_id = '$user_id'"
      ) or die('cart query failed');

      if(mysqli_num_rows($cart_query) > 0){

         while($cart_item = mysqli_fetch_assoc($cart_query)){

            $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';

            $sub_total = $cart_item['price'] * $cart_item['quantity'];

            $cart_total += $sub_total;
         }
      }

      $total_products = implode(',', $cart_products);

      /* Check duplicate order */

      $order_query = mysqli_query(
         $conn,
         "SELECT * FROM orders
          WHERE name = '$name'
          AND number = '$number'
          AND email = '$email'
          AND method = '$method'
          AND address = '$address'
          AND total_products = '$total_products'
          AND total_price = '$cart_total'"
      ) or die('order query failed');

      if($cart_total == 0){

         $error_message = 'Your cart is empty.';

      }
      elseif(mysqli_num_rows($order_query) > 0){

         $error_message = 'Order placed already!';

      }
      else{

         /* Insert order */

         mysqli_query(
            $conn,
            "INSERT INTO orders
            (
               user_id,
               name,
               number,
               email,
               method,
               address,
               total_products,
               total_price,
               placed_on
            )
            VALUES
            (
               '$user_id',
               '$name',
               '$number',
               '$email',
               '$method',
               '$address',
               '$total_products',
               '$cart_total',
               '$placed_on'
            )"
         ) or die('insert order failed');

         /* Delete cart */

         mysqli_query(
            $conn,
            "DELETE FROM cart WHERE user_id = '$user_id'"
         ) or die('delete cart failed');

         $success_message = 'Thank you for your order!';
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
   <title>Checkout</title>

   <style>

      *{
         margin:0;
         padding:0;
         box-sizing:border-box;
         font-family:Arial, sans-serif;
      }

      body{
         background:#f5f5f5;
         color:#111;
      }

      /* Header */

      .header{
         width:100%;
         background:#fff;
         padding:20px 10%;
         display:flex;
         align-items:center;
         justify-content:space-between;
         box-shadow:0 2px 5px rgba(0,0,0,.1);
      }

      .logo{
         font-size:27px;
         font-weight:bold;
      }

      .logo span{
         color:#d000ff;
      }

      .navbar a{
         text-decoration:none;
         color:#111;
         font-size:18px;
         margin-left:20px;
      }

      /* Checkout */

      .checkout{
         width:90%;
         max-width:1300px;
         margin:15px auto;
         background:#fff;
         padding:20px;
         border:1px solid #111;
      }

      .checkout h1{
         background:#000;
         color:#fff;
         text-align:center;
         padding:22px;
         border-radius:5px;
         margin-bottom:25px;
         font-size:28px;
      }

      .flex{
         display:grid;
         grid-template-columns:1fr 1fr;
         gap:25px 15px;
      }

      .inputBox{
         width:100%;
      }

      .inputBox span{
         display:block;
         font-size:18px;
         margin-bottom:8px;
      }

      .inputBox input,
      .inputBox select{
         width:100%;
         padding:15px;
         border:2px solid #222;
         border-radius:5px;
         font-size:17px;
         outline:none;
      }

      .inputBox input:focus,
      .inputBox select:focus{
         border-color:#d000ff;
      }

      .btn{
         width:100%;
         padding:15px;
         margin-top:25px;
         border:none;
         background:#000;
         color:#fff;
         font-size:18px;
         cursor:pointer;
         border-radius:5px;
      }

      .btn:hover{
         background:#333;
      }

      .error{
         background:#ffe0e0;
         color:#b00000;
         padding:15px;
         margin-bottom:20px;
         border-radius:5px;
         text-align:center;
      }

      .success{
         background:#dfffe0;
         color:green;
         padding:15px;
         margin-bottom:20px;
         border-radius:5px;
         text-align:center;
      }

      @media(max-width:700px){

         .flex{
            grid-template-columns:1fr;
         }

         .header{
            padding:15px;
         }

         .navbar{
            display:none;
         }

      }

   </style>

</head>

<body>

<!-- Header -->
<header class="header">

   <div class="logo">
      CERAMIC <span>HUB</span>
   </div>

   <nav class="navbar">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="shop.php">Shop</a>
      <a href="category.php">Category</a>
      <a href="orders.php">Orders</a>
      <a href="contact.php">Contact</a>
   </nav>

</header>

<!-- Checkout -->
<section class="checkout">

   <h1>Place Your Order</h1>

   <?php if(!empty($error_message)): ?>
      <div class="error">
         <?php echo $error_message; ?>
      </div>
   <?php endif; ?>

   <?php if(!empty($success_message)): ?>
      <div class="success">
         <?php echo $success_message; ?>
      </div>
   <?php endif; ?>

   <form action="" method="POST">

      <div class="flex">

         <!-- Name -->
         <div class="inputBox">
            <span>Your Name:</span>
            <input
               type="text"
               name="name"
               required
               value="<?php echo htmlspecialchars($user_name); ?>"
               placeholder="Enter your name">
         </div>

         <!-- Number -->
         <div class="inputBox">
            <span>Your Number:</span>
            <input
               type="text"
               name="number"
               required
               value="<?php echo htmlspecialchars($user_number); ?>"
               placeholder="Enter your number"
               maxlength="10"
               pattern="\d{10}">
         </div>

         <!-- Email -->
         <div class="inputBox">
            <span>Your Email:</span>
            <input
               type="email"
               name="email"
               required
               value="<?php echo htmlspecialchars($user_email); ?>"
               placeholder="Enter your email">
         </div>

         <!-- Payment -->
         <div class="inputBox">
            <span>Payment Method:</span>
            <select name="method" required>
               <option value="Cash on Delivery">Cash on Delivery</option>
               <option value="Credit Card">Credit Card</option>
               <option value="Paytm">Paytm</option>
               <option value="Paypal">Paypal</option>
            </select>
         </div>

         <!-- Address -->
         <div class="inputBox">
            <span>Address Line 01:</span>
            <input
               type="text"
               name="flat"
               required
               value="<?php echo htmlspecialchars($user_address); ?>"
               placeholder="e.g. Flat No.">
         </div>

         <!-- Street -->
         <div class="inputBox">
            <span>Address Line 02:</span>
            <input
               type="text"
               name="street"
               required
               placeholder="e.g. Street Name">
         </div>

         <!-- City -->
         <div class="inputBox">
            <span>City:</span>
            <input
               type="text"
               name="city"
               required
               value="<?php echo htmlspecialchars($user_city); ?>"
               placeholder="e.g. Surendranagar">
         </div>

         <!-- State -->
         <div class="inputBox">
            <span>State:</span>
            <input
               type="text"
               name="state"
               required
               value="<?php echo htmlspecialchars($user_state); ?>"
               placeholder="e.g. Gujarat">
         </div>

         <!-- Country -->
         <div class="inputBox">
            <span>Country:</span>
            <input
               type="text"
               name="country"
               required
               value="India"
               placeholder="e.g. India">
         </div>

         <!-- Pin -->
         <div class="inputBox">
            <span>Pin Code:</span>
            <input
               type="text"
               name="pin_code"
               required
               placeholder="e.g. 363001"
               maxlength="6"
               pattern="\d{6}">
         </div>

      </div>

      <input
         type="submit"
         name="order"
         value="Order Now"
         class="btn">

   </form>

</section>

</body>

</html>