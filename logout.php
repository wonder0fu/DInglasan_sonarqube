<?php
session_start();
require_once "functions.php";

if (!empty($_SESSION["user_id"])) {
  logAction($_SESSION["user_id"], "Logged out");
}

session_destroy();
header("Location: /DINGLASAN-MIDTERM/index.php");
exit;