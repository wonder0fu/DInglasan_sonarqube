<?php
require_once "../auth.php";
requireRole("admin");

require_once "../config.php";
require_once "../functions.php";

$msg = "";
$error = "";

// CREATE USER
if (isset($_POST["create_user"])) {
  $newUser = trim($_POST["new_username"] ?? "");
  $newPass = $_POST["new_password"] ?? "";

  if ($newUser === "" || $newPass === "") {
    $error = "Please enter username and password.";
  } elseif (strlen($newPass) < 6) {
    $error = "Password must be at least 6 characters.";
  } else {
    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $role = "user";

    $stmt = $mysqli->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $newUser, $hash, $role);

    if ($stmt->execute()) {
      $newId = $stmt->insert_id;
      logAction($_SESSION["user_id"], "Created user account: $newUser", "user", $newId);
      $msg = "User created successfully!";
    } else {
      $error = "Could not create user. Username might already exist.";
    }
    $stmt->close();
  }
}

// DELETE USER
if (isset($_POST["delete_user"])) {
  $deleteId = (int)($_POST["delete_id"] ?? 0);

  if ($deleteId === (int)$_SESSION["user_id"]) {
    $error = "You cannot delete your own account.";
  } else {
    $stmt = $mysqli->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    $res = $stmt->get_result();
    $u = $res->fetch_assoc();
    $stmt->close();

    if (!$u) {
      $error = "User not found.";
    } else {
      $username = $u["username"];

      $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
      $stmt->bind_param("i", $deleteId);
      $stmt->execute();
      $stmt->close();

      logAction($_SESSION["user_id"], "Deleted user account: $username", "user", $deleteId);
      $msg = "User deleted.";
    }
  }
}

// PROMOTE USER TO ADMIN
if (isset($_POST["promote_user"])) {
  $promoteId = (int)($_POST["promote_id"] ?? 0);

  $stmt = $mysqli->prepare("SELECT username, role FROM users WHERE id = ?");
  $stmt->bind_param("i", $promoteId);
  $stmt->execute();
  $res = $stmt->get_result();
  $u = $res->fetch_assoc();
  $stmt->close();

  if (!$u) {
    $error = "User not found.";
  } elseif ($u["role"] === "admin") {
    $error = "That user is already an admin.";
  } else {
    $stmt = $mysqli->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $stmt->bind_param("i", $promoteId);
    $stmt->execute();
    $stmt->close();

    logAction($_SESSION["user_id"], "Elevated user to admin: " . $u["username"], "user", $promoteId);
    $msg = "User promoted to admin.";
  }
}

// DEMOTE ADMIN TO USER (DE-ADMIN)
if (isset($_POST["demote_user"])) {
  $demoteId = (int)($_POST["demote_id"] ?? 0);

  if ($demoteId === (int)$_SESSION["user_id"]) {
    $error = "You cannot demote your own account.";
  } else {
    $stmt = $mysqli->prepare("SELECT username, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $demoteId);
    $stmt->execute();
    $res = $stmt->get_result();
    $u = $res->fetch_assoc();
    $stmt->close();

    if (!$u) {
      $error = "User not found.";
    } elseif ($u["role"] !== "admin") {
      $error = "That user is not an admin.";
    } else {
      $stmt = $mysqli->prepare("UPDATE users SET role = 'user' WHERE id = ?");
      $stmt->bind_param("i", $demoteId);
      $stmt->execute();
      $stmt->close();

      logAction($_SESSION["user_id"], "Demoted admin to user: " . $u["username"], "user", $demoteId);
      $msg = "Admin demoted to user.";
    }
  }
}

// Fetch users list
$users = [];
$res = $mysqli->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
  $users[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - Manage Users</title>
   <link rel="stylesheet" href="/DINGLASAN-MIDTERM/assets/style.css">
  <style>
    body{
      margin:0;
      font-family: Arial, Helvetica, sans-serif;
      background:transparent;
      display:flex;
      justify-content:center;
      align-items:flex-start;
      padding:40px 16px;
      min-height:100vh;
    }
    .box{
      background:#ffffff;
      width: 1000px;
      max-width: 100%;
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
      display:flex;
      justify-content:flex-start;
      align-items:center;
      gap:12px;
      flex-wrap:wrap;
      margin-bottom:18px;
    }
    .topbar a{
      text-decoration:none;
      color:#222;
      border:1px solid #ccc;
      padding:10px 12px;
      border-radius:8px;
      font-size:14px;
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

    .section-title{
      margin: 18px 0 10px;
      font-size:15px;
      font-weight:bold;
      color: #901a22;   
    }

    .form-grid{
      display:grid;
      grid-template-columns: 1fr 1fr auto;
      gap:12px;
      align-items:end;
    }
    label{
      font-size:13px;
      color:#444;
      display:block;
      margin-bottom:6px;
    }
    input{
      width:100%;
      padding:12px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:14px;
      box-sizing:border-box;
    }
    .btn{
      padding:12px 14px;
      border:none;
      border-radius:8px;
      background:#901a22;
      color:#fff;
      font-size:14px;
      cursor:pointer;
      white-space:nowrap;
    }
    .btn:hover{ background:#6f1319; }

    .btn-outline{
      background:#fff;
      color:#222;
      border:1px solid #ccc;
    }
    .btn-outline:hover{ background:#f2f2f2; }

    hr{
      border:none;
      border-top:1px solid #eee;
      margin:22px 0;
    }

    table{
      width:100%;
      border-collapse:collapse;
      overflow:hidden;
      border-radius:10px;
    }
    th, td{
      padding:12px;
      border-bottom:1px solid #eee;
      text-align:left;
      font-size:14px;
      vertical-align:top;
    }
    th{
      background:#f8f8f8;
      font-size:13px;
      color:#444;
      border-bottom:1px solid #e9e9e9;
    }
    .actions{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      align-items:center;
    }
    .tag-you{
      color:#777;
      font-size:13px;
    }

    @media (max-width: 720px){
      .form-grid{ grid-template-columns: 1fr; }
      .box{ padding: 22px; }
      .btn{ width:100%; }
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Manage Users</div>

    <div class="topbar">
      <a href="/DINGLASAN-MIDTERM/admin/dashboard.php">← Back to Dashboard</a>
    </div>

    <?php if ($msg): ?>
      <div class="notice success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="notice danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="section-title">Create User</div>
    <form method="POST">
      <div class="form-grid">
        <div>
          <label>Username</label>
          <input name="new_username" required>
        </div>
        <div>
          <label>Password</label>
          <input type="password" name="new_password" required>
        </div>
        <div>
          <button class="btn" type="submit" name="create_user">Create User</button>
        </div>
      </div>
    </form>

    <hr>

    <div class="section-title">Existing Users</div>
    <table>
      <tr>
        <th style="width:70px;">ID</th>
        <th>Username</th>
        <th style="width:120px;">Role</th>
        <th style="width:180px;">Created</th>
        <th style="width:320px;">Actions</th>
      </tr>

      <?php foreach ($users as $u): ?>
        <tr>
          <td><?php echo (int)$u["id"]; ?></td>
          <td><?php echo htmlspecialchars($u["username"]); ?></td>
          <td><?php echo htmlspecialchars($u["role"]); ?></td>
          <td><?php echo htmlspecialchars($u["created_at"]); ?></td>
          <td>
            <div class="actions">
              <?php if ($u["role"] === "user"): ?>
                <form method="POST">
                  <input type="hidden" name="promote_id" value="<?php echo (int)$u["id"]; ?>">
                  <button class="btn" type="submit" name="promote_user">Promote</button>
                </form>
              <?php endif; ?>

              <?php if ($u["role"] === "admin" && (int)$u["id"] !== (int)$_SESSION["user_id"]): ?>
                <form method="POST">
                  <input type="hidden" name="demote_id" value="<?php echo (int)$u["id"]; ?>">
                  <button class="btn btn-outline" type="submit" name="demote_user">Demote</button>
                </form>
              <?php endif; ?>

              <?php if ((int)$u["id"] !== (int)$_SESSION["user_id"]): ?>
                <form method="POST" onsubmit="return confirm('Delete this user?');">
                  <input type="hidden" name="delete_id" value="<?php echo (int)$u["id"]; ?>">
                  <button class="btn btn-outline" type="submit" name="delete_user">Delete</button>
                </form>
              <?php else: ?>
                <span class="tag-you">(you)</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>