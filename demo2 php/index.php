<?php
declare(strict_types=1);

$fName = '';
$lName = '';
$email = '';
$agreed = false;
$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$fName = trim((string)($_POST['fName'] ?? ''));
$lName = trim((string)($_POST['lName'] ?? ''));
$email = trim((string)($_POST['user_email'] ?? ''));
$agreed = isset($_POST['correct']) && $_POST['correct'] === 'yes';

if ($fName === '') {
$errors[] = 'Please enter your first name.';
}
if ($lName === '') {
$errors[] = 'Please enter your last name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = 'Please enter a valid email address.';
}
if (!$agreed) {
$errors[] = 'Please confirm that your information is accurate.';
}

if (empty($errors)) {
$submitted = true;
}
}

$e = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apply for Scholarship — Hunter Devs</title>
<style>
* { box-sizing: border-box; }
body {
font-family: system-ui, sans-serif;
background: #121212;
color: #f5f5f5;
margin: 0;
padding: 2rem;
display: flex;
justify-content: center;
}
.app-shell {
background: #1e1e1e;
border-radius: 12px;
padding: 2rem;
max-width: 500px;
width: 100%;
box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
}
.brand-tag {
color: #f5b700;
font-weight: 700;
font-size: 0.85rem;
text-transform: uppercase;
letter-spacing: 0.08em;
}
h1 { margin: 0.25rem 0 0.5rem; }
.lead { color: #b5b5b5; margin-top: 0; font-size: 0.95rem; }
fieldset {
border: 1px solid #333;
border-radius: 8px;
padding: 1rem 1.25rem;
margin: 1rem 0;
}
legend { padding: 0 0.5rem; font-weight: 600; color: #ddd; }
.grid-two { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
.input-group { margin-bottom: 0.9rem; display: flex; flex-direction: column; gap: 0.35rem; }
label { font-size: 0.9rem; color: #ddd; }
input[type="text"], input[type="email"] {
padding: 0.6rem 0.75rem;
border-radius: 6px;
border: 1px solid #444;
background: #2a2a2a;
color: #fff;
font-size: 0.95rem;
}
.confirm-row {
display: flex;
align-items: center;
gap: 0.5rem;
margin: 1rem 0 1.25rem;
font-size: 0.9rem;
}
.submit-btn, .reset-link {
display: inline-block;
background: #f5b700;
color: #121212;
font-weight: 700;
border: none;
border-radius: 8px;
padding: 0.7rem 1.2rem;
font-size: 1rem;
cursor: pointer;
width: 100%;
text-align: center;
text-decoration: none;
}
.submit-btn:hover, .reset-link:hover { background: #ffd038; }
.error-box {
background: #3b1c1c;
border: 1px solid #b94a48;
color: #ffb3b3;
padding: 0.75rem 1rem;
border-radius: 8px;
margin-bottom: 1rem;
font-size: 0.9rem;
}
.error-box ul { margin: 0.25rem 0 0; padding-left: 1.2rem; }
.success-box {
background: #1b3322;
border: 1px solid #3c8c53;
padding: 1.25rem;
border-radius: 8px;
margin-top: 1rem;
}
.success-box h2 { margin-top: 0; color: #7ee29a; }
</style>
</head>
<body>
<div class="app-shell">
<header class="app-header">
<span class="brand-tag">Hunter Devs</span>
<h1 id="page-title">Scholarship Application</h1>
<p class="lead">Complete the details below to submit your entry.</p>
</header>

<?php if (!empty($errors)): ?>
<div class="error-box" role="alert">
<strong>Please fix the following:</strong>
<ul>
<?php foreach ($errors as $error): ?>
<li><?= $e($error) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<?php if ($submitted): ?>
<section class="success-box">
<h2>Application Received</h2>
<p>Thank you, <strong><?= $e($fName . ' ' . $lName) ?></strong>!</p>
<p>We recorded a confirmation notice for <strong><?= $e($email) ?></strong>.</p>
<a href="index.php" class="reset-link">Submit Another Application</a>
</section>
<?php else: ?>
<section class="form-card" aria-labelledby="page-title">
<form method="post" action="index.php" class="entry-form" novalidate>
<fieldset class="student-details">
<legend>Applicant Details</legend>
<div class="grid-two">
<div class="input-group">
<label for="given_name">Given name</label>
<input type="text" id="given_name" name="fName" value="<?= $e($fName) ?>" autocomplete="given-name" required autofocus>
</div>
<div class="input-group">
<label for="surname">Family name</label>
<input type="text" id="surname" name="lName" value="<?= $e($lName) ?>" autocomplete="family-name" required>
</div>
</div>
<div class="input-group">
<label for="contact_email">Contact email</label>
<input type="email" id="contact_email" name="user_email" value="<?= $e($email) ?>" autocomplete="email" placeholder="name@domain.com" required>
</div>
</fieldset>

<div class="confirm-row">
<input type="checkbox" id="accuracy_confirm" name="correct" value="yes" <?= $agreed ? 'checked' : '' ?>>
<label for="accuracy_confirm">I confirm that my submitted details are true.</label>
</div>

<button type="submit" class="submit-btn">Submit Application</button>
</form>
</section>
<?php endif; ?>
</div>
</body>
</html>
