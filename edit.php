<?php
require "db.php";
require "lib.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = array_values(donor_from_post());
    $v[] = $id;
    $stmt = $conn->prepare("UPDATE donors SET first_name=?, last_name=?, mobile=?,
        blood_group=?, district=?, gender=?, donation_date=? WHERE id=?");
    $stmt->bind_param("sssssssi", ...$v);
    if (!$stmt->execute()) die("Update failed.");
    header("Location: view.php");
    exit;
}
$stmt = $conn->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) die("Donor not found.");
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>তথ্য পরিবর্তন | রক্তবন্ধন</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<header><a class="logo" href="home.php">রক্তবন্ধন</a>
<nav><a href="view.php">ডোনার তালিকা</a><a class="btn" href="index.php">ডোনার হোন</a></nav></header>
<main class="wrap narrow"><h1>ডোনারের তথ্য পরিবর্তন</h1>
<form class="card" method="POST">
<input type="hidden" name="id" value="<?= $id ?>">
<label>নামের প্রথম অংশ<input name="first_name" required value="<?= e($row['first_name'] ?? '') ?>"></label>
<label>নামের শেষ অংশ<input name="last_name" required value="<?= e($row['last_name'] ?? '') ?>"></label>
<label>মোবাইল<input type="tel" name="mobile" required pattern="\+?[0-9]{10,15}" placeholder="01XXXXXXXXX" value="<?= e($row['mobile'] ?? '') ?>"></label>
<label>রক্তের গ্রুপ<select name="blood_group" required><option value="">বেছে নিন</option><?php options(GROUPS, $row['blood_group'] ?? ''); ?></select></label>
<label>জেলা<select name="district" required><option value="">বেছে নিন</option><?php options(DISTRICTS, $row['district'] ?? ''); ?></select></label>
<fieldset><legend>লিঙ্গ</legend>
<label><input type="radio" name="gender" value="Female" required <?= ($row['gender'] ?? '') === 'Female' ? 'checked' : '' ?>> নারী</label>
<label><input type="radio" name="gender" value="Male" <?= ($row['gender'] ?? '') === 'Male' ? 'checked' : '' ?>> পুরুষ</label></fieldset>
<label>শেষ রক্তদানের তারিখ<input type="date" name="donation_date" value="<?= e($row['donation_date'] ?? '') ?>"></label>
<div class="form-actions">
<button class="btn" type="submit">আপডেট করুন</button>
<a class="btn-secondary" href="view.php">বাতিল</a>
</div>
</form>
</main>
</body>
</html>
