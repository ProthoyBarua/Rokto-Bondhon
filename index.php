<?php require "lib.php"; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>রেজিস্ট্রেশন | রক্তবন্ধন</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<header><a class="logo" href="home.php">রক্তবন্ধন</a>
<nav><a href="view.php">ডোনার তালিকা</a><a class="btn is-active" href="index.php" aria-current="page">ডোনার হোন</a></nav></header>
<main class="wrap narrow"><h1>ডোনার রেজিস্ট্রেশন</h1>
<form class="card" method="POST" action="save.php">
<label>নামের প্রথম অংশ<input name="first_name" required value=""></label>
<label>নামের শেষ অংশ<input name="last_name" required value=""></label>
<label>মোবাইল<input type="tel" name="mobile" required pattern="\+?[0-9]{10,15}" placeholder="01XXXXXXXXX" value=""></label>
<label>রক্তের গ্রুপ<select name="blood_group" required><option value="">বেছে নিন</option><?php options(GROUPS, ''); ?></select></label>
<label>জেলা<select name="district" required><option value="">বেছে নিন</option><?php options(DISTRICTS, ''); ?></select></label>
<fieldset><legend>লিঙ্গ</legend>
<label><input type="radio" name="gender" value="Female" required> নারী</label>
<label><input type="radio" name="gender" value="Male"> পুরুষ</label></fieldset>
<label>শেষ রক্তদানের তারিখ<input type="date" name="donation_date" value=""></label>
<button class="btn" type="submit">রেজিস্টার করুন</button>
</form>
</main>
</body>
</html>
