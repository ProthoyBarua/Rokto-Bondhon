<?php require "lib.php"; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>হোম | রক্তবন্ধন</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<header><a class="logo" href="home.php">রক্তবন্ধন</a>
<nav><a href="view.php">ডোনার তালিকা</a><a class="btn" href="index.php">ডোনার হোন</a></nav></header>
<section class="hero"><div class="wrap">
<h1>এক ব্যাগ রক্ত,<br>একটি জীবন</h1>
<p>আপনার কাছের রক্তদাতা খুঁজুন, অথবা নিজে দাতা হিসেবে যোগ দিন।</p>
<form class="card grid" method="GET" action="view.php">
<label>নাম বা মোবাইল<input name="search" placeholder="নাম বা মোবাইল নম্বর"></label>
<label>রক্তের গ্রুপ<select name="group"><option value="">সব</option><?php options(GROUPS, ''); ?></select></label>
<label>জেলা<select name="district"><option value="">সব</option><?php options(DISTRICTS, ''); ?></select></label>
<button class="btn" type="submit">ডোনার খুঁজুন</button>
</form></div></section>
<main class="wrap"><h2>রক্তের গ্রুপ বেছে নিন</h2>
<div class="groups"><?php foreach (GROUPS as $g): ?><a href="view.php?group=<?= urlencode($g) ?>"><?= e($g) ?></a><?php endforeach; ?></div>
<h2>কে রক্ত দিতে পারবেন?</h2>
<p>সাধারণত বয়স ১৮–৬০ বছর, ওজন অন্তত ৪৫–৫০ কেজি, এবং আগের দানের ৩–৪ মাস পর। চূড়ান্ত সিদ্ধান্ত নেবেন স্বাস্থ্যকর্মী।</p></main>
</body>
</html>
