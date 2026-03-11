<?php
require_once "config.php";

function logAction($actorId, $action, $targetType = null, $targetId = null) {
  global $mysqli;

  $stmt = $mysqli->prepare(
    "INSERT INTO logs (actor_id, action, target_type, target_id)
     VALUES (?,?,?,?)"
  );

  $stmt->bind_param("issi", $actorId, $action, $targetType, $targetId);
  $stmt->execute();
  $stmt->close();
}