<?php
require_once "../auth.php";
requireRole("user");

require_once "../config.php";


$stmt = $mysqli->prepare("
  SELECT action, target_type, target_id, created_at
  FROM logs
  WHERE actor_id = ?
  ORDER BY created_at DESC
");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();

$logs = [];
while ($row = $result->fetch_assoc()) {
  $logs[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - My History</title>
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
      background:#fff;
      width: 900px;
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

    .section-title{
      margin: 18px 0 10px;
      font-size:15px;
      font-weight:bold;
      color:#901a22;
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
    .muted{
      color:#777;
      font-size:13px;
      margin-top:4px;
    }

    @media (max-width: 720px){
      .box{ padding: 22px; }
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Denim Workshop Inventory </div>

    <div class="topbar">
      <a href="/DINGLASAN-MIDTERM/user/dashboard.php">← Back to Dashboard</a>
    </div>

    <div class="section-title">Recent Activity</div>
    <div class="muted">This shows actions you performed (login, add item, update stock, etc.).</div>

    <div style="margin-top:14px;"></div>

    <table>
      <tr>
        <th>Action</th>
        <th style="width:120px;">Target</th>
        <th style="width:90px;">ID</th>
        <th style="width:180px;">Date & Time</th>
      </tr>

      <?php if (empty($logs)): ?>
        <tr>
          <td colspan="4">No history yet.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?php echo htmlspecialchars($log["action"]); ?></td>
            <td><?php echo htmlspecialchars($log["target_type"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($log["target_id"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($log["created_at"]); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>