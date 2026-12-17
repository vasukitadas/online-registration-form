<?php
// Redirect direct GET requests back to the application form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Helper to safely sanitize string output
function clean_input($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

// Collect and sanitize form fields
$firstName     = clean_input($_POST['first_name'] ?? '');
$lastName      = clean_input($_POST['last_name'] ?? '');
$dob           = clean_input($_POST['dob'] ?? '');
$gender        = clean_input($_POST['gender'] ?? '');
$email         = clean_input($_POST['email'] ?? '');
$phone         = clean_input($_POST['phone'] ?? '');
$address       = clean_input($_POST['address'] ?? '');
$city          = clean_input($_POST['city'] ?? '');
$state         = clean_input($_POST['state'] ?? '');
$postalCode    = clean_input($_POST['postal_code'] ?? '');
$country       = clean_input($_POST['country'] ?? '');
$program       = clean_input($_POST['program'] ?? '');
$qualification = clean_input($_POST['qualification'] ?? '');
$notes         = clean_input($_POST['notes'] ?? '');
$declaration   = clean_input($_POST['declaration'] ?? '');

$interestsRaw = $_POST['interests'] ?? [];
$interests = [];
if (is_array($interestsRaw)) {
    foreach ($interestsRaw as $item) {
        $cleaned = clean_input($item);
        if ($cleaned !== '') {
            $interests[] = $cleaned;
        }
    }
}

// Server-side validation
$errors = [];
if ($firstName === '')     $errors[] = 'First name is required.';
if ($lastName === '')      $errors[] = 'Last name is required.';
if ($dob === '')           $errors[] = 'Date of birth is required.';
if ($gender === '')        $errors[] = 'Gender is required.';
if ($email === '' || !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}
if ($phone === '' || strlen(preg_replace('/\D/', '', $phone)) < 10) {
    $errors[] = 'A valid phone number (at least 10 digits) is required.';
}
if ($address === '')       $errors[] = 'Street address is required.';
if ($city === '')          $errors[] = 'City is required.';
if ($state === '')         $errors[] = 'State / Province is required.';
if ($postalCode === '')    $errors[] = 'PIN / Postal code is required.';
if ($country === '')       $errors[] = 'Country is required.';
if ($program === '')       $errors[] = 'Program / Course selection is required.';
if ($qualification === '') $errors[] = 'Highest qualification is required.';
if ($declaration !== 'Agreed') $errors[] = 'You must agree to the declaration.';

// Generate reference ID and timestamp for valid submissions
$referenceId = 'APP-' . date('Y') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
$submittedAt = date('d M Y, h:i A');

// Format DOB nicely if valid
$formattedDob = $dob;
if ($dob !== '') {
    $timestamp = strtotime($dob);
    if ($timestamp !== false) {
        $formattedDob = date('d M Y', $timestamp);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Summary - Online Registration</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <div class="header-inner">
        <div>
          <p class="institution-name">Admissions &amp; Student Records</p>
          <h1>Application Submission Summary</h1>
        </div>
        <span class="term-badge">Academic Year 2026–27</span>
      </div>
    </div>
  </header>

  <main class="container page-main">
    <div class="summary-card">
      <?php if (!empty($errors)): ?>
        <div class="status-banner status-error">
          <div class="status-icon">!</div>
          <div>
            <h2>Submission Incomplete</h2>
            <p>Please review the following issues and submit the form again.</p>
          </div>
        </div>

        <ul class="error-list">
          <?php foreach ($errors as $err): ?>
            <li><?php echo $err; ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="form-actions">
          <a href="index.html" class="btn btn-primary">Return to Form</a>
        </div>

      <?php else: ?>
        <div class="status-banner status-success">
          <div class="status-icon">&#10003;</div>
          <div>
            <h2>Application Submitted Successfully</h2>
            <p>Thank you, <?php echo $firstName . ' ' . $lastName; ?>. Your registration details have been recorded.</p>
          </div>
        </div>

        <div class="meta-strip">
          <div><strong>Reference ID:</strong> <?php echo $referenceId; ?></div>
          <div><strong>Submitted On:</strong> <?php echo $submittedAt; ?></div>
          <div><strong>Status:</strong> Received</div>
        </div>

        <section class="summary-section">
          <h3>1. Personal Information</h3>
          <table class="details-table">
            <tr>
              <th>Full Name</th>
              <td><?php echo $firstName . ' ' . $lastName; ?></td>
            </tr>
            <tr>
              <th>Date of Birth</th>
              <td><?php echo $formattedDob; ?></td>
            </tr>
            <tr>
              <th>Gender</th>
              <td><?php echo $gender; ?></td>
            </tr>
          </table>
        </section>

        <section class="summary-section">
          <h3>2. Contact Details</h3>
          <table class="details-table">
            <tr>
              <th>Email Address</th>
              <td><?php echo $email; ?></td>
            </tr>
            <tr>
              <th>Phone Number</th>
              <td><?php echo $phone; ?></td>
            </tr>
            <tr>
              <th>Address</th>
              <td><?php echo $address . ', ' . $city . ', ' . $state . ' - ' . $postalCode . ', ' . $country; ?></td>
            </tr>
          </table>
        </section>

        <section class="summary-section">
          <h3>3. Program &amp; Background</h3>
          <table class="details-table">
            <tr>
              <th>Selected Program</th>
              <td><?php echo $program; ?></td>
            </tr>
            <tr>
              <th>Highest Qualification</th>
              <td><?php echo $qualification; ?></td>
            </tr>
            <tr>
              <th>Areas of Interest</th>
              <td>
                <?php if (!empty($interests)): ?>
                  <div class="tag-list">
                    <?php foreach ($interests as $interest): ?>
                      <span class="tag"><?php echo $interest; ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <span>None specified</span>
                <?php endif; ?>
              </td>
            </tr>
            <tr>
              <th>Statement / Notes</th>
              <td><?php echo $notes !== '' ? nl2br($notes) : 'No additional notes provided.'; ?></td>
            </tr>
            <tr>
              <th>Declaration</th>
              <td>Confirmed &amp; Agreed</td>
            </tr>
          </table>
        </section>

        <div class="form-actions">
          <a href="index.html" class="btn btn-secondary">Submit Another Application</a>
          <button type="button" onclick="window.print()" class="btn btn-primary">Print Confirmation</button>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>Online Application Portal &middot; Web Technology Assignment</p>
    </div>
  </footer>
</body>
</html>
