<?php
session_start();

function requireLogin() {
  if (empty($_SESSION["user_id"])) {
    header("Location: /DINGLASAN-MIDTERM/index.php");
    exit;
  }
}

function requireRole($role) {
  requireLogin();
  if (empty($_SESSION["role"]) || $_SESSION["role"] !== $role) {
    http_response_code(403);
    echo "403 Forbidden - You don't have access to this page.";
    exit;
  }
}