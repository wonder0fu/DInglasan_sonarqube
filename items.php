<?php
require_once "../auth.php";
requireRole("user");

require_once "../config.php";
require_once "../functions.php";

$msg = "";
$error = "";

// CATEGORY - UNIT
function categoryToUnit($category) {
  if ($category === "Fabric") return "yards";
  if ($category === "Hardware") return "pcs";
  if ($category === "Thread") return "spools";
  return "";
}

// ADD ITEM TYPE
if (isset($_POST["add_item"])) {
  $itemName = trim($_POST["item_name"] ?? "");
  $category = $_POST["category"] ?? "";
  $quantity = (int)($_POST["quantity"] ?? 0);

  $unit = categoryToUnit($category);

  if ($itemName === "") {
    $error = "Item name is required.";
  } elseif ($unit === "") {
    $error = "Please choose a valid category.";
  } elseif ($quantity < 0) {
    $error = "Quantity cannot be negative.";
  } else {
    $stmt = $mysqli->prepare("INSERT INTO items (item_name, category, unit, quantity, created_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $itemName, $category, $unit, $quantity, $_SESSION["user_id"]);

    if ($stmt->execute()) {
      $newId = $stmt->insert_id;
      logAction($_SESSION["user_id"], "Added item type: $itemName ($category) qty=$quantity $unit", "item", $newId);
      $msg = "Item added!";
    } else {
      $error = "Could not add item. It may already exist.";
    }
    $stmt->close();
  }
}

// FETCH ITEMS LIST
$items = [];
$res = $mysqli->query("SELECT id, item_name, category, unit, quantity, created_at FROM items ORDER BY category, item_name");
while ($row = $res->fetch_assoc()) {
  $items[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - Items</title>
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
      justify-content:space-between;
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
      color:#901a22;
    }

    .form-grid{
      display:grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap:12px;
      align-items:end;
    }
    label{
      font-size:13px;
      color:#444;
      display:block;
      margin-bottom:6px;
    }
    input, select{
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
      background:#901a22;
      color:#fff;
      font-size:14px;
      cursor:pointer;
    }
    button:hover{ background:#6f1319; }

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

   
    @media (max-width: 720px){
      .form-grid{ grid-template-columns: 1fr; }
      .box{ padding: 22px; }
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>MadebyARD</h2>
    <div class="subtitle">Denim Workshop Inventory</div>

    <div class="topbar">
      <a href="/DINGLASAN-MIDTERM/user/dashboard.php">← Back to Dashboard</a>
    </div>

    <?php if ($msg): ?>
      <div class="notice success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="notice danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="section-title">Add Item Type</div>

    <form method="POST">
      <div class="form-grid">
        <div>
          <label>Item Name</label>
          <input name="item_name" placeholder="e.g., 12 oz redline selvedge denim (indigo)" required>
        </div>

        <div>
          <label>Category</label>
          <select name="category" required>
            <option value="">-- Select --</option>
            <option value="Fabric">Fabric (yards)</option>
            <option value="Hardware">Hardware (pcs)</option>
            <option value="Thread">Thread (spools)</option>
          </select>
        </div>

        <div>
          <label>Starting Quantity</label>
          <input type="number" name="quantity" value="0" min="0" required>
        </div>
      </div>

      <div style="margin-top:12px;">
        <button type="submit" name="add_item">Add Item</button>
      </div>
    </form>

    <hr>

    <div class="section-title">Current Items</div>
    <table>
      <tr>
        <th style="width:60px;">ID</th>
        <th>Item Name</th>
        <th style="width:120px;">Category</th>
        <th style="width:140px;">Quantity</th>
        <th style="width:170px;">Created</th>
      </tr>

      <?php if (empty($items)): ?>
        <tr>
          <td colspan="5">No items yet. Add your first item above.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo (int)$it["id"]; ?></td>
            <td><?php echo htmlspecialchars($it["item_name"]); ?></td>
            <td><?php echo htmlspecialchars($it["category"]); ?></td>
            <td><?php echo (int)$it["quantity"] . " " . htmlspecialchars($it["unit"]); ?></td>
            <td><?php echo htmlspecialchars($it["created_at"]); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>