<?php
declare(strict_types=1);

/**
 * Assignment 2: Server-Side Form Handler & Formatted Output Renderer (PHP)
 * Supports both jQuery AJAX JSON responses and direct HTML POST submissions.
 */

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_POST['ajax']) && $_POST['ajax'] === '1')
);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function clean_input(?string $value): string
{
    return trim((string) $value);
}

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Collect & sanitize fields
$fullName    = clean_input($_POST['fullName'] ?? '');
$email       = clean_input($_POST['email'] ?? '');
$phone       = clean_input($_POST['phone'] ?? '');
$dob         = clean_input($_POST['dob'] ?? '');
$gender      = clean_input($_POST['gender'] ?? '');
$program     = clean_input($_POST['program'] ?? '');
$semester    = clean_input($_POST['semester'] ?? '');
$cgpa        = clean_input($_POST['cgpa'] ?? '');
$address     = clean_input($_POST['address'] ?? '');
$declaration = clean_input($_POST['declaration'] ?? '');
$skillsRaw   = $_POST['skills'] ?? [];
$skills      = is_array($skillsRaw) ? array_values(array_filter(array_map('clean_input', $skillsRaw))) : [];

// Server-side validation
$errors = [];

if (mb_strlen($fullName) < 2) {
    $errors['fullName'] = 'Full name must be at least 2 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please provide a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors['phone'] = 'Mobile number must be exactly 10 digits.';
}
$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
if ($dob === '' || !$dobDate || $dobDate->format('Y-m-d') !== $dob) {
    $errors['dob'] = 'Please enter a valid date of birth.';
}
if (!in_array($gender, ['Female', 'Male', 'Other'], true)) {
    $errors['gender'] = 'Please select a valid gender option.';
}
if ($program === '') {
    $errors['program'] = 'Please select a program.';
}
if ($semester === '') {
    $errors['semester'] = 'Please select your semester.';
}
if ($cgpa === '' || !is_numeric($cgpa) || (float) $cgpa < 0 || (float) $cgpa > 100) {
    $errors['cgpa'] = 'Enter a valid CGPA (0-10) or Percentage (0-100).';
}
if (count($skills) === 0) {
    $errors['skills'] = 'Select at least one technical interest.';
}
if (mb_strlen($address) < 8) {
    $errors['address'] = 'Please provide your complete residential address.';
}
if ($declaration !== 'Yes') {
    $errors['declaration'] = 'You must accept the declaration.';
}

if (!empty($errors)) {
    if ($isAjax) {
        http_response_code(422);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => 'Please fix the highlighted validation errors.',
            'errors'  => $errors,
        ]);
        exit;
    }

    // Standard POST fallback error output
    http_response_code(422);
    ?><!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Submission Error</title>
      <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
      <div class="page-wrapper">
        <div class="card">
          <h1>Validation Error</h1>
          <ul>
            <?php foreach ($errors as $msg): ?>
              <li><?= esc($msg) ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="index.php" class="btn btn-primary">&larr; Go Back to Form</a>
        </div>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Generate Reference ID and formatted timestamp
date_default_timezone_set('Asia/Kolkata');
$referenceId = 'APP-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$submittedAt = date('d M Y, h:i A');
$formattedDob = $dobDate->format('d M Y');

// Build formatted HTML receipt block
ob_start();
?>
<div class="receipt-banner">
  <div>
    <h2>Application Submitted Successfully</h2>
    <p>Submitted on <?= esc($submittedAt) ?> (IST)</p>
  </div>
  <div class="ref-pill">Ref ID: <?= esc($referenceId) ?></div>
</div>

<table class="summary-table" aria-label="Submitted Application Details">
  <tbody>
    <tr>
      <th scope="row">Application Reference</th>
      <td><strong><?= esc($referenceId) ?></strong></td>
    </tr>
    <tr>
      <th scope="row">Full Name</th>
      <td><?= esc($fullName) ?></td>
    </tr>
    <tr>
      <th scope="row">Email Address</th>
      <td><?= esc($email) ?></td>
    </tr>
    <tr>
      <th scope="row">Mobile Number</th>
      <td>+91 <?= esc($phone) ?></td>
    </tr>
    <tr>
      <th scope="row">Date of Birth</th>
      <td><?= esc($formattedDob) ?></td>
    </tr>
    <tr>
      <th scope="row">Gender</th>
      <td><?= esc($gender) ?></td>
    </tr>
    <tr>
      <th scope="row">Program Applied</th>
      <td><?= esc($program) ?></td>
    </tr>
    <tr>
      <th scope="row">Current Semester</th>
      <td><?= esc($semester) ?></td>
    </tr>
    <tr>
      <th scope="row">CGPA / Percentage</th>
      <td><?= esc($cgpa) ?></td>
    </tr>
    <tr>
      <th scope="row">Technical Interests</th>
      <td>
        <?php foreach ($skills as $skill): ?>
          <span class="skill-chip"><?= esc($skill) ?></span>
        <?php endforeach; ?>
      </td>
    </tr>
    <tr>
      <th scope="row">Residential Address</th>
      <td><?= nl2br(esc($address)) ?></td>
    </tr>
    <tr>
      <th scope="row">Declaration Status</th>
      <td>Verified &amp; Accepted</td>
    </tr>
  </tbody>
</table>

<div class="form-actions no-print">
  <button type="button" class="btn btn-success" id="printApplicationBtn" onclick="window.print()">Print Application</button>
  <?php if ($isAjax): ?>
    <button type="button" class="btn btn-secondary" id="newApplicationBtn">Submit Another Application</button>
  <?php else: ?>
    <a href="index.php" class="btn btn-secondary">Submit Another Application</a>
  <?php endif; ?>
</div>
<?php
$renderedHtml = ob_get_clean();

if ($isAjax) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success'     => true,
        'referenceId' => $referenceId,
        'html'        => $renderedHtml,
    ]);
    exit;
}

// Standard non-AJAX POST HTML page output
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Confirmation | <?= esc($referenceId) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="page-wrapper">
    <header class="app-header no-print">
      <span class="badge">Registration Confirmed</span>
      <h1>Application Summary</h1>
    </header>
    <main>
      <section class="card" id="applicationResult" style="display: block;">
        <?= $renderedHtml ?>
      </section>
    </main>
  </div>
</body>
</html>
