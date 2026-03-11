<?php
require_once "../auth.php";
requireRole("user");

require_once "../config.php";
require_once "../functions.php";

$msg = "";
$error = "";

// HANDLE STOCK UPDATE
if (isset($_POST["update_stock"])) {
  $itemId = (int)($_POST["item_id"] ?? 0);
  $change = (int)($_POST["quantity_change"] ?? 0);

  if ($itemId <= 0) {
    $error = "Invalid item.";
  } else {

    // Get current item info
    $stmt = $mysqli->prepare("SELECT item_name, quantity, unit FROM items WHERE id = ?");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $res = $stmt->get_result();
    $item = $res->fetch_assoc();
    $stmt->close();

    if (!$item) {
      $error = "Item not found.";
    } else {
      $newQty = (int)$item["quantity"] + $change;

      if ($newQty < 0) {
        $error = "Stock cannot go below zero.";
      } else {

        // QUANTITY = 0 then remove
        if ($newQty == 0) {
          $stmt = $mysqli->prepare("DELETE FROM items WHERE id = ?");
          $stmt->bind_param("i", $itemId);
          $stmt->execute();
          $stmt->close();

          logAction(
            $_SESSION["user_id"],
            "Stock reached 0 — item removed: {$item['item_name']} (changed by $change {$item['unit']})",
            "item",
            $itemId
          );

          $msg = "Stock reached 0. Item was removed from inventory.";
        } else {
          
          $stmt = $mysqli->prepare("UPDATE items SET quantity = ? WHERE id = ?");
          $stmt->bind_param("ii", $newQty, $itemId);
          $stmt->execute();
          $stmt->close();

          logAction(
            $_SESSION["user_id"],
            "Updated stock: {$item['item_name']} changed by $change {$item['unit']} (New: $newQty {$item['unit']})",
            "item",
            $itemId
          );

          $msg = "Stock updated successfully!";
        }
      }
    }
  }
}

// Fetch items 
$items = [];
$res = $mysqli->query("SELECT id, item_name, category, quantity, unit FROM items WHERE quantity > 0 ORDER BY category, item_name");
while ($row = $res->fetch_assoc()) {
  $items[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>MadebyARD - Update Stock</title>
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
      color:#901a22;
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
      color:#901a22;
    }

    .form-grid{
      display:grid;
      grid-template-columns: 2fr 1fr;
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
    .hint{
      font-size:12px;
      color:#666;
      margin-top:6px;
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

    <div class="section-title">Update Stock Quantity</div>

    <form method="POST">
      <div class="form-grid">
        <div>
          <label>Item</label>
          <select name="item_id" required>
            <option value="">-- Select Item --</option>
            <?php foreach ($items as $it): ?>
              <option value="<?php echo (int)$it["id"]; ?>">
                <?php echo htmlspecialchars($it["item_name"]) . " (" . (int)$it["quantity"] . " " . htmlspecialchars($it["unit"]) . ")"; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label>Quantity Change</label>
          <input type="number" name="quantity_change" required placeholder="e.g., 10 or -5">
          <div class="hint">Positive = add stock, Negative = subtract</div>
        </div>
      </div>

      <div style="margin-top:12px;">
        <button type="submit" name="update_stock">Update Stock</button>
      </div>
    </form>

    <hr>

    <div class="section-title">Current Stock</div>
    <table>
      <tr>
        <th>Item Name</th>
        <th style="width:140px;">Category</th>
        <th style="width:160px;">Quantity</th>
      </tr>

      <?php if (empty($items)): ?>
        <tr><td colspan="3">No items in stock.</td></tr>
      <?php else: ?>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo htmlspecialchars($it["item_name"]); ?></td>
            <td><?php echo htmlspecialchars($it["category"]); ?></td>
            <td><?php echo (int)$it["quantity"] . " " . htmlspecialchars($it["unit"]); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>