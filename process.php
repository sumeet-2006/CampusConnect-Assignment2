<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
// Accept only string values and remove surrounding whitespace.
function input($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
// Escape output so submitted HTML cannot execute in the browser.
function escape($value) { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$labels = ['name'=>'Student Name', 'usn'=>'USN', 'dob'=>'Date of Birth', 'gender'=>'Gender', 'email'=>'Email', 'mobile'=>'Mobile Number', 'address'=>'Address', 'course'=>'Course', 'semester'=>'Semester'];
$data = [];
$errors = [];
$limits = ['name'=>100, 'usn'=>20, 'dob'=>10, 'gender'=>10, 'email'=>150, 'mobile'=>10, 'address'=>500, 'course'=>10, 'semester'=>10];
foreach ($labels as $key => $label) {
    $data[$key] = input($key);
    if ($data[$key] === '') $errors[] = "$label is required.";
    elseif (strlen($data[$key]) > $limits[$key]) $errors[] = "$label is too long.";
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9]{10}$/D', $data['mobile'])) $errors[] = 'Enter a valid 10-digit mobile number.';
$date = DateTime::createFromFormat('!Y-m-d', $data['dob']);
if (!$date || $date->format('Y-m-d') !== $data['dob'] || $data['dob'] > date('Y-m-d')) $errors[] = 'Enter a valid date of birth.';
if (!in_array($data['gender'], ['Male','Female'], true)) $errors[] = 'Select a valid gender.';
if (!in_array($data['course'], ['CSE','AIML','ECE','ISE'], true)) $errors[] = 'Select a valid course.';
if (!in_array($data['semester'], ['1st','2nd','3rd','4th','5th','6th','7th','8th'], true)) $errors[] = 'Select a valid semester.';
if ($errors) http_response_code(422);
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>CampusConnect | Registration Details</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container result">
<?php if ($errors): ?>
<header><span class="eyebrow">REGISTRATION</span><h1>Check your details</h1><p>Registration was not submitted. Correct the following information.</p></header>
<ul class="error"><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul>
<div class="buttons"><a class="button" href="index.php">Back to Registration</a></div>
<?php else: ?>
<header><span class="eyebrow">CAMPUSCONNECT / CONFIRMATION</span><div class="success-mark" aria-hidden="true">&#10003;</div><h1>Registration Successful!</h1><p>Your submitted student details are shown below.</p></header>
<h2>Your application summary</h2>
<dl class="details">
<?php foreach ($labels as $key => $label): ?>
<div><dt><?= escape($label) ?></dt><dd><?= escape($data[$key]) ?><?= $key === 'semester' ? ' Semester' : '' ?></dd></div>
<?php endforeach; ?>
</dl>
<div class="buttons"><button type="button" onclick="window.print()">Print Details</button><a class="button secondary" href="index.php">Back to Registration</a></div>
<p class="note">Academic demonstration only. No database record is created.</p>
<?php endif; ?>
<footer>Web Technology · Programming Assignment 2</footer></main></body></html>
