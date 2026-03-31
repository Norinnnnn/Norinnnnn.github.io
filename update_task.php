<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) exit();

$id = $_POST["id"] ?? 0;
$status = $_POST["completed"] ?? 0;
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("UPDATE tasks SET completed=? WHERE id=? AND user_id=?");
$stmt->bind_param("iii", $status, $id, $user_id);
$stmt->execute();

echo "success";
?>