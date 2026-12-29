<?php
require "db.php";
require "lib.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php"); exit; }

$v = array_values(donor_from_post());
$stmt = $conn->prepare("INSERT INTO donors
    (first_name, last_name, mobile, blood_group, district, gender, donation_date)
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", ...$v);
if (!$stmt->execute()) die("Could not save the donor.");
header("Location: view.php");
