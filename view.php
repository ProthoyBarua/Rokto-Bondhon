<?php
require "db.php";
require "lib.php";

$search = trim(preg_replace('/\s+/', ' ', $_GET['search'] ?? '') ?? '');
$group = trim($_GET['group'] ?? '');
$district = trim($_GET['district'] ?? '');
$where = [];
$args = [];
if ($group !== '') { $where[] = "blood_group = ?"; $args[] = $group; }
if ($district !== '') { $where[] = "district = ?"; $args[] = $district; }
if ($search !== '') {
    $searchOr = [];
    $fullLike = "%$search%";
    $searchOr[] = "CONCAT_WS(' ', TRIM(first_name), TRIM(last_name)) LIKE ?";
    $searchOr[] = "mobile LIKE ?";
    array_push($args, $fullLike, $fullLike);

    $asciiSearch = strtr($search, [
        '০'=>'0','১'=>'1','২'=>'2','৩'=>'3','৪'=>'4',
        '৫'=>'5','৬'=>'6','৭'=>'7','৮'=>'8','৯'=>'9'
    ]);
    $digits = preg_replace('/[^0-9]/', '', $asciiSearch) ?? '';
    if ($digits !== '' && preg_match('/^[0-9\s+\-()]+$/', $asciiSearch)) {
        $normMobile = "REPLACE(REPLACE(REPLACE(REPLACE(mobile, ' ', ''), '-', ''), '+', ''), '(', '')";
        $normMobile = "REPLACE($normMobile, ')', '')";
        $searchOr[] = "$normMobile LIKE ?";
        $args[] = "%$digits%";
        if (strlen($digits) >= 13 && strpos($digits, '880') === 0) {
            $searchOr[] = "$normMobile LIKE ?";
            $args[] = "%" . substr($digits, 2) . "%";
        }
    }

    $tokens = array_values(array_filter(explode(' ', $search), fn($t) => $t !== ''));
    if (count($tokens) > 1) {
        $tokenAnd = [];
        foreach ($tokens as $t) {
            $tokenAnd[] = "(first_name LIKE ? OR last_name LIKE ? OR mobile LIKE ?)";
            $tLike = "%$t%";
            array_push($args, $tLike, $tLike, $tLike);
        }
        $searchOr[] = "(" . implode(" AND ", $tokenAnd) . ")";
    }

    $where[] = "(" . implode(" OR ", $searchOr) . ")";
}
$stmt = $conn->prepare("SELECT * FROM donors" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY id DESC");
if ($args) $stmt->bind_param(str_repeat("s", count($args)), ...$args);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ডোনার তালিকা | রক্তবন্ধন</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<header><a class="logo" href="home.php">রক্তবন্ধন</a>
<nav><a class="is-active" href="view.php" aria-current="page">ডোনার তালিকা</a><a class="btn" href="index.php">ডোনার হোন</a></nav></header>
<main class="wrap"><h1>ডোনার তালিকা</h1>
<form class="card grid" method="GET" action="view.php">
<label>নাম বা মোবাইল<input name="search" placeholder="নাম বা মোবাইল নম্বর" value="<?= e($search) ?>"></label>
<label>রক্তের গ্রুপ<select name="group"><option value="">সব</option><?php options(GROUPS, $group); ?></select></label>
<label>জেলা<select name="district"><option value="">সব</option><?php options(DISTRICTS, $district); ?></select></label>
<button class="btn" type="submit">খুঁজুন</button><a class="btn-secondary" href="view.php">সব দেখুন</a>
</form>
<p><?= $result->num_rows ?> জন ডোনার</p>
<div class="table"><table>
<tr><th>গ্রুপ</th><th>নাম</th><th>মোবাইল</th><th>জেলা</th><th>লিঙ্গ</th><th>শেষ দান</th><th>অ্যাকশন</th></tr>
<?php while ($r = $result->fetch_assoc()): ?>
<tr><td><b><?= e($r['blood_group']) ?></b></td>
<td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
<td><a href="tel:<?= e($r['mobile']) ?>"><?= e($r['mobile']) ?></a></td>
<td><?= e($r['district']) ?></td><td><?= e($r['gender']) ?></td><td><?= e($r['donation_date'] ?: '-') ?></td>
<td class="actions"><a class="btn-secondary btn-sm" href="edit.php?id=<?= (int)$r['id'] ?>">পরিবর্তন</a>
<form method="POST" action="delete.php" data-confirm="<?= e($r['first_name'] . ' ' . $r['last_name']) ?> ডোনারকে মুছে ফেলবেন?" onsubmit="return confirm('এই ডোনারকে মুছে ফেলবেন?')">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn-danger-outline btn-sm" type="submit">মুছুন</button></form></td></tr>
<?php endwhile; ?>
<?php if (!$result->num_rows): ?><tr><td colspan="7">কোনো ডোনার পাওয়া যায়নি।<?php if ($search !== '' && ($group !== '' || $district !== '')): ?> <a class="btn-secondary btn-sm" href="view.php?search=<?= urlencode($search) ?>">সব গ্রুপ ও জেলায় খুঁজুন</a><?php endif; ?></td></tr><?php endif; ?>
</table></div></main>
</body>
</html>
