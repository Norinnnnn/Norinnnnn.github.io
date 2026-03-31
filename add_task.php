<?php
session_start();
include "config.php";

if (!isset($_SESSION["user_id"])) exit();

$user_id  = $_SESSION["user_id"];
$text     = $_POST["text"] ?? "";
$category = $_POST["category"] ?? "";
$due      = $_POST["due"] ?? null;
$priority = $_POST["priority"] ?? "medium";

if (!empty($text)) {

    $stmt = $conn->prepare(
        "INSERT INTO tasks (user_id, text, category, due, priority)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("issss",
        $user_id, $text, $category, $due, $priority
    );

    if ($stmt->execute()) echo "success";
}
?>