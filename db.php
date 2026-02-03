<?php
$host = "127.0.0.1";
$user = "root";  // XAMPP default
$pass = "";      // XAMPP default (empty)
$db   = "notepad";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
  die("Database connection failed: " . $mysqli->connect_error);
}
