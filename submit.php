<?php
// Accept only POST requests and validate every field on the server.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html', true, 303);
    exit;
}
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Kolkata');
function field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function charCount($value) {
    $count = preg_match_all('/./us', $value);
    return $count === false ? PHP_INT_MAX : $count;
}
$name = field('name');
$email = field('email');
$phone = field('phone');
$dob = field('dob');
$gender = field('gender');
$course = field('course');
$semester = field('semester');
$address = field('address');
$errors = [];
if (charCount($name) < 2 || charCount($name) > 100) $errors[] = 'Enter a name between 2 and 100 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9]{10}$/D', $phone)) $errors[] = 'Enter a 10-digit mobile number.';
$date = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $dob) ? DateTime::createFromFormat('!Y-m-d', $dob) : false;
if (!$date || $date->format('Y-m-d') !== $dob || $date > new DateTime('today') || $date->format('Y') === '0000') $errors[] = 'Enter a valid date of birth that is not in the future.';
if (!in_array($gender, ['Male', 'Female', 'Other', 'Prefer not to say'], true)) $errors[] = 'Select a valid gender option.';
if (!in_array($course, ['B.E. - CSE', 'B.E. - ISE', 'B.E. - ECE', 'B.E. - AIML', 'Other'], true)) $errors[] = 'Select a valid course.';
if (!in_array($semester, ['1','2','3','4','5','6','7','8'], true)) $errors[] = 'Select a valid semester.';
if ($address === '' || charCount($address) > 300) $errors[] = 'Enter an address of up to 300 characters.';
if (field('consent') !== 'yes') $errors[] = 'Confirm that the information is correct.';
if ($errors) http_response_code(422);
$details = [
    'Full Name' => $name, 'Email Address' => $email, 'Mobile Number' => $phone,
    'Date of Birth' => $date ? $date->format('d-m-Y') : '', 'Gender' => $gender,
    'Course' => $course, 'Semester' => $semester, 'Address' => $address
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css">
  <script src="result.js" defer></script>
</head>
<body>
<header><h1>Student Registration</h1><p>Application Result</p></header>
<main><section class="panel">
<?php if ($errors): ?>
  <h2>Submission Unsuccessful</h2>
  <div class="error-box" role="alert"><p>Please correct the following:</p><ul>
  <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
  </ul></div>
  <div class="actions"><a class="button" href="index.html">Return to Form</a></div>
<?php else: ?>
  <h2>Application Submitted Successfully!</h2>
  <p class="success">Your details have been received and validated.</p>
  <h3>Submitted Details</h3>
  <table><tbody>
  <?php foreach ($details as $label => $value): ?>
    <tr><th scope="row"><?= e($label) ?></th><td class="result-value"><?= e($value) ?></td></tr>
  <?php endforeach; ?>
  </tbody></table>
  <div class="actions"><a class="button" href="index.html">New Registration</a><button type="button" id="printDetails" class="secondary">Print Details</button></div>
<?php endif; ?>
</section></main>
<footer>Web Programming Assignment | Student Registration System</footer>
</body>
</html>
