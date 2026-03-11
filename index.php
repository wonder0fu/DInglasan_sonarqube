<?php
session_start();
require_once "config.php";
require_once "functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($username !== "" && $password !== "") {
    $stmt = $mysqli->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user["password_hash"])) {
      $_SESSION["user_id"] = (int)$user["id"];
      $_SESSION["username"] = $user["username"];
      $_SESSION["role"] = $user["role"];

      logAction($_SESSION["user_id"], "Logged in");

      if ($user["role"] === "admin") {
        header("Location: /DINGLASAN-MIDTERM/admin/dashboard.php");
      } else {
        header("Location: /DINGLASAN-MIDTERM/user/dashboard.php");
      }
      exit;
    } else {
      $error = "Invalid username or password.";
    }
  } else {
    $error = "Please fill in all fields.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - Login</title>
   <link rel="stylesheet" href="/DINGLASAN-MIDTERM/assets/style.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background-color: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      background: #ffffff;
      padding: 40px;
      width: 360px;
      box-shadow: 0 6px 18px rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      text-align: center;
    }

    h2 {
      margin-bottom: 5px;
      font-weight: bold;
      letter-spacing: 1px;
      color: #901a22;
    }

    .subtitle {
      font-size: 13px;
      color: #777;
      margin-bottom: 25px;
      letter-spacing: 0.5px;
    }

    input {
      width: 100%;
      padding: 13px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    button {
      width: 100%;
      padding: 13px;
      background-color:#901a22;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
    }

    button:hover {
      background-color:#6f1319;
    }

    .error {
      color: red;
      margin-bottom: 15px;
      font-size: 14px;
    }
  html::before
  {
  background: transparent ;
  }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Denim Workshop Inventory</div>

    <?php if ($error): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>