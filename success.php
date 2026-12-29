
<?php
function clean($key) {
    return htmlspecialchars(trim($_POST[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$name = clean('full_name');
$email = clean('email');
$phone = clean('phone');
$dob = clean('dob');
$gender = clean('gender');
$qualification = clean('qualification');
$programme = clean('programme');
$address = clean('address');

if (!$name || !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $_POST['phone'] ?? '') || !$dob ||
    !$gender || !$qualification || !$programme || !$address ||
    ($_POST['terms'] ?? '') !== 'yes') {
    header('Location: register.php?error=invalid');
    exit;
}

$reference = 'ENR' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application submitted | EnrollNow</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body class="success-page">

<header class="topbar">
<a class="brand" href="index.php"><span class="brand-mark">E</span> Enroll<span>Now</span></a>
<nav>
<a href="index.php">Home</a>
<a href="register.php">Registration</a>
</nav>
<a class="nav-cta" href="index.php">Home <span>↗</span></a>
</header>

<main class="success-wrap">

<div class="success-intro">
<div class="success-check">✓</div>
<div class="eyebrow">SUBMISSION COMPLETE</div>
<h1>You're all <em>set!</em></h1>
<p>Your application has been submitted successfully. Here is a summary of the information you provided.</p>
</div>

<section class="receipt">

<div class="receipt-top">
<div>
<span class="receipt-label">APPLICATION RECEIPT</span>
<h2>Registration details</h2>
</div>
<span class="submitted-tag">✓ SUBMITTED</span>
</div>

<div class="reference">
<span>REFERENCE NUMBER</span>
<strong><?= $reference ?></strong>
</div>

<div class="receipt-grid">
<div><small>Full name</small><b><?= $name ?></b></div>
<div><small>Email address</small><b><?= $email ?></b></div>
<div><small>Phone number</small><b><?= $phone ?></b></div>
<div><small>Date of birth</small><b><?= $dob ?></b></div>
<div><small>Gender</small><b><?= $gender ?></b></div>
<div><small>Qualification</small><b><?= $qualification ?></b></div>
<div><small>Programme</small><b><?= $programme ?></b></div>
<div><small>Address</small><b><?= nl2br($address) ?></b></div>
</div>

<div class="receipt-foot">
<span>Keep your reference number for future communication.</span>
<span><?= date('d M Y') ?></span>
</div>

</section>

<div class="success-actions">
<a class="btn btn-primary" href="register.php">Submit another application <span>→</span></a>
<a class="text-link" href="index.php">Back to home</a>
</div>

</main>

<footer>
<a class="brand footer-brand" href="index.php"><span class="brand-mark">E</span> Enroll<span>Now</span></a>
<span>© 2026 EnrollNow. Online registration portal.</span>
</footer>

</body>
</html>
