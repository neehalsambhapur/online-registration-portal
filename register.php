<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration | EnrollNow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script defer src="assets/script.js"></script>
</head>
<body class="form-page">
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">E</span> Enroll<span>Now</span></a><nav><a href="index.php">Home</a><a class="active" href="register.php">Registration</a></nav><a class="nav-cta" href="index.php">Back to home <span>↗</span></a></header>
<main class="form-shell">
  <div class="form-heading"><div><div class="eyebrow"><span class="pulse"></span> APPLICATION FORM</div><h1>Let's get to <em>know you.</em></h1><p>Complete the details below to submit your registration.</p></div><div class="step-pill"><span>01</span> / 01 · YOUR DETAILS</div></div>
  <form id="registrationForm" action="success.php" method="POST" novalidate>
    <section class="form-panel">
      <div class="section-heading"><span class="section-icon">✳</span><div><h2>Personal information</h2><p>Basic details to identify your application.</p></div></div>
      <div class="field-grid">
        <label class="field full">Full name <span>*</span><input type="text" name="full_name" id="full_name" placeholder="Enter your full name" required minlength="2"><small class="error"></small></label>
        <label class="field">Email address <span>*</span><input type="email" name="email" id="email" placeholder="you@example.com" required><small class="error"></small></label>
        <label class="field">Phone number <span>*</span><input type="tel" name="phone" id="phone" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required><small class="error"></small></label>
        <label class="field">Date of birth <span>*</span><input type="date" name="dob" id="dob" required><small class="error"></small></label>
        <label class="field">Gender <span>*</span><select name="gender" id="gender" required><option value="">Select gender</option><option>Male</option><option>Female</option><option>Prefer not to say</option><option>Other</option></select><small class="error"></small></label>
      </div>
    </section>
    <section class="form-panel">
      <div class="section-heading"><span class="section-icon">⌁</span><div><h2>Application details</h2><p>Choose the programme you are interested in.</p></div></div>
      <div class="field-grid">
        <label class="field">Qualification <span>*</span><select name="qualification" id="qualification" required><option value="">Select qualification</option><option>PUC / 12th</option><option>Diploma</option><option>Undergraduate</option><option>Postgraduate</option><option>Other</option></select><small class="error"></small></label>
        <label class="field">Programme <span>*</span><select name="programme" id="programme" required><option value="">Select programme</option><option>Web Development</option><option>Artificial Intelligence</option><option>Data Science</option><option>Cybersecurity</option><option>Other</option></select><small class="error"></small></label>
        <label class="field full">Address <span>*</span><textarea name="address" id="address" rows="3" placeholder="House number, street, city, state" required></textarea><small class="error"></small></label>
      </div>
      <label class="consent"><input type="checkbox" id="terms" name="terms" value="yes" required><span>I confirm that the information provided is accurate and agree to be contacted regarding this application.</span></label><small class="error terms-error"></small>
    </section>
    <div class="submit-row"><p><span>*</span> Required fields</p><button class="btn btn-primary submit-btn" type="submit">Submit application <span>→</span></button></div>
  </form>
</main>
<footer><a class="brand footer-brand" href="index.php"><span class="brand-mark">E</span> Enroll<span>Now</span></a><span>© 2026 EnrollNow. Online registration portal.</span></footer>
</body></html>