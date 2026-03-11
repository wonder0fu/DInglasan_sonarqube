<?php
require_once "auth.php";
requireLogin();

require_once "config.php";
require_once "functions.php";

$msg = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $current = $_POST["current_password"] ?? "";
  $new1 = $_POST["new_password"] ?? "";
  $new2 = $_POST["confirm_password"] ?? "";

  if ($new1 !== $new2) {
    $error = "New passwords do not match.";
  } elseif (strlen($new1) < 6) {
    $error = "Password must be at least 6 characters.";
  } else {
    $stmt = $mysqli->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row && password_verify($current, $row["password_hash"])) {
      $newHash = password_hash($new1, PASSWORD_DEFAULT);

      $stmt = $mysqli->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
      $stmt->bind_param("si", $newHash, $_SESSION["user_id"]);
      $stmt->execute();
      $stmt->close();

      logAction($_SESSION["user_id"], "Changed password");
      $msg = "Password updated successfully!";
    } else {
      $error = "Current password is incorrect.";
    }
  }
}

// Decide dashboard link based on role
$dashboardLink = ($_SESSION["role"] === "admin")
  ? "/DINGLASAN-MIDTERM/admin/dashboard.php"
  : "/DINGLASAN-MIDTERM/user/dashboard.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - Change Password</title>
   <link rel="stylesheet" href="/DINGLASAN-MIDTERM/assets/style.css">
  <style>
    body{
      margin:0;
      font-family: Arial, Helvetica, sans-serif;
      background:transparent;
      display:flex;
      justify-content:center;
      align-items:center;
      min-height:100vh;
      padding:20px;
    }
    .box{
      background:#fff;
      width: 420px;
      padding: 34px;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2{
      margin:0 0 6px;
      letter-spacing:1px;
      color: #901a22;
    }
    .subtitle{
      color:#777;
      font-size:13px;
      margin-bottom:18px;
    }
    .topbar{
      margin-bottom:18px;
    }
    .topbar a{
      text-decoration:none;
      color:#222;
      border:1px solid #ccc;
      padding:8px 12px;
      border-radius:8px;
      font-size:13px;
      background:#fff;
    }
    .topbar a:hover{ background:#f2f2f2; }

    .notice{
      padding:12px 14px;
      border-radius:8px;
      margin: 12px 0 18px;
      font-size:14px;
    }
    .success{ background:#e8f7ee; color:#0f5132; border:1px solid #b7e4c7; }
    .danger{ background:#fdecec; color:#842029; border:1px solid #f5c2c7; }

    label{
      font-size:13px;
      color:#444;
      display:block;
      margin-bottom:6px;
      margin-top:12px;
    }
    input{
      width:100%;
      padding:12px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:14px;
      box-sizing:border-box;
    }
    button{
      width:100%;
      padding:12px;
      border:none;
      border-radius:8px;
      background:#901a22;;
      color:#fff;
      font-size:14px;
      cursor:pointer;
      margin-top:18px;
    }
    button:hover{ background:#6f1319; }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Change Password</div>

    <div class="topbar">
      <a href="<?php echo $dashboardLink; ?>">← Back to Dashboard</a>
    </div>

    <?php if ($msg): ?>
      <div class="notice success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="notice danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Current Password</label>
      <input type="password" name="current_password" required>

      <label>New Password</label>
      <input type="password" name="new_password" required>

      <label>Confirm New Password</label>
      <input type="password" name="confirm_password" required>

      <button type="submit">Update Password</button>
    </form>
  </div>
</body>
</html>