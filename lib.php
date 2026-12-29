<?php
const GROUPS = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
const DISTRICTS = ['Dhaka','Chattogram','Noakhali','Cumilla','Gazipur','Rajshahi','Khulna','Sylhet','Mymensingh','Barishal','Rangpur'];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function options($list, $selected) {
    foreach ($list as $v) {
        echo '<option value="' . e($v) . '"' . ($v === $selected ? ' selected' : '') . '>' . e($v) . '</option>';
    }
}

function donor_from_post() {
    $d = [];
    foreach (['first_name','last_name','mobile','blood_group','district','gender','donation_date'] as $k) {
        $d[$k] = trim($_POST[$k] ?? '');
    }
    if ($d['first_name'] === '' || $d['last_name'] === '') die('Name is required.');
    if (!preg_match('/^\+?[0-9]{10,15}$/', $d['mobile'])) die('Invalid mobile number.');
    if (!in_array($d['blood_group'], GROUPS, true)) die('Invalid blood group.');
    if (!in_array($d['district'], DISTRICTS, true)) die('Invalid district.');
    if (!in_array($d['gender'], ['Male','Female'], true)) die('Invalid gender.');
    if ($d['donation_date'] === '') $d['donation_date'] = null;
    return $d;
}
