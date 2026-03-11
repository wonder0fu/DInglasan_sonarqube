<?php
require_once "../auth.php";
requireRole("admin");

require_once "../config.php";

// Fetch logs with actor username
$stmt = $mysqli->prepare("
  SELECT logs.id, logs.action, logs.target_type, logs.target_id,
         logs.created_at, users.username AS actor_name
  FROM logs
  LEFT JOIN users ON logs.actor_id = users.id
  ORDER BY logs.created_at DESC
");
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
  <title>MadebyARD - Logs</title>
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

    .section-title{
      margin: 18px 0 10px;
      font-size:15px;
      font-weight:bold;
      color: #901a22;
    }
    .muted{
      color:#777;
      font-size:13px;
      margin-top:4px;
      margin-bottom:14px;
      line-height:1.4;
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

    .pill{
      display:inline-block;
      padding:4px 10px;
      border-radius:999px;
      font-size:12px;
      border:1px solid #ddd;
      background:#fafafa;
      color:#444;
    }

    @media (max-width: 720px){
      .box{ padding: 22px; }
      th:nth-child(1), td:nth-child(1),
      th:nth-child(4), td:nth-child(4){
        display:none; 
      }
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">System Logs</div>

    <div class="topbar">
      <a href="/DINGLASAN-MIDTERM/admin/dashboard.php">← Back to Dashboard</a>
    </div>

    <div class="section-title">Extracted User Actions / Events</div>
   

    <table>
      <tr>
        <th style="width:70px;">ID</th>
        <th style="width:140px;">Actor</th>
        <th>Action</th>
        <th style="width:120px;">Target Type</th>
        <th style="width:90px;">Target ID</th>
        <th style="width:190px;">Date & Time</th>
      </tr>

      <?php if (empty($logs)): ?>
        <tr>
          <td colspan="6">No logs yet.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td><?php echo (int)$log["id"]; ?></td>
            <td><?php echo htmlspecialchars($log["actor_name"] ?? "Unknown"); ?></td>
            <td><?php echo htmlspecialchars($log["action"]); ?></td>
            <td>
              <?php if (!empty($log["target_type"])): ?>
                <span class="pill"><?php echo htmlspecialchars($log["target_type"]); ?></span>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($log["target_id"] ?? "-"); ?></td>
            <td><?php echo htmlspecialchars($log["created_at"]); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>