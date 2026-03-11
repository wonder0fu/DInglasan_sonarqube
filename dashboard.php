<?php
require_once "../auth.php";
requireRole("user");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - User</title>
   <link rel="stylesheet" href="/DINGLASAN-MIDTERM/assets/style.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .box {
      background: #fff;
      width: 520px;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2 { margin: 0 0 6px; 
        letter-spacing: 1px; 
        color: #901a22; 
       }
    .subtitle { color: #777; font-size: 13px; margin-bottom: 22px; }
   .welcome {
     margin-bottom: 18px;
    font-size: 14px;
    color: #901a22;   
    }
    .menu a {
      display: block;
      text-decoration: none;
      background: #901a22;
      color: #fff;
      padding: 12px 14px;
      border-radius: 8px;
      margin-bottom: 10px;
      font-size: 14px;
    }
    .menu a:hover { background: #6f1319; }
    .menu a.secondary {
      background: #fff;
      color: #222;
      border: 1px solid #ccc;
    }
    .menu a.secondary:hover { background: #f2f2f2; }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Denim Workshop Inventory</div>

    <div class="welcome">
      Welcome, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> (User)
    </div>

    <div class="menu">
      <a href="/DINGLASAN-MIDTERM/user/items.php">Add / View Item Types</a>
      <a href="/DINGLASAN-MIDTERM/user/update_stock.php">Update Stock Quantity</a>
      <a href="/DINGLASAN-MIDTERM/user/history.php">My History Log</a>
      <a class="secondary" href="/DINGLASAN-MIDTERM/change_password.php">Change Password</a>
      <a class="secondary" href="/DINGLASAN-MIDTERM/logout.php">Logout</a>
    </div>
  </div>
</body>
</html>