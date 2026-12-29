<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: view.php"); exit; }

$id = (int)($_POST['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM donors WHERE id = ?");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) die("Could not delete the donor.");
header("Location: view.php");
