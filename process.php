<?php
declare(strict_types=1);

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function postString(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function textLength(string $value): int
{
    $length = preg_match_all('/./us', $value);

    return $length === false ? PHP_INT_MAX : $length;
}

$data = [
    'name' => postString('name'),
    'email' => postString('email'),
    'phone' => postString('phone'),
    'dob' => postString('dob'),
    'gender' => postString('gender'),
    'course' => postString('course'),
    'address' => postString('address'),
];
$genders = ['Male', 'Female', 'Other'];
$courses = [
    'Computer Science',
    'Information Science',
    'Electronics',
    'Mechanical',
    'Civil',
];
$errors = [];

if ($data['name'] === '' || textLength($data['name']) > 100) {
    $errors[] = 'Enter your name (up to 100 characters).';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 254) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $data['phone'])) {
    $errors[] = 'Enter a 10-digit mobile number.';
}

$birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $data['dob']);
if (
    !$birthDate
    || $birthDate->format('Y-m-d') !== $data['dob']
    || $birthDate > new DateTimeImmutable('today')
) {
    $errors[] = 'Enter a valid date of birth that is not in the future.';
}
if (!in_array($data['gender'], $genders, true)) {
    $errors[] = 'Choose a valid gender option.';
}
if (!in_array($data['course'], $courses, true)) {
    $errors[] = 'Choose a valid course.';
}
if ($data['address'] === '' || textLength($data['address']) > 1000) {
    $errors[] = 'Enter your address (up to 1000 characters).';
}

if ($errors !== []) {
    http_response_code(422);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title><?= $errors === [] ? 'Registration Successful' : 'Check Registration Details' ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <main class="container receipt-container">
        <?php if ($errors !== []): ?>
            <div class="result-icon error-icon" aria-hidden="true">!</div>
            <div class="form-header">
                <p class="eyebrow">REGISTRATION NOT COMPLETED</p>
                <h1>Please check your details</h1>
                <p class="subtitle">Some information is missing or invalid.</p>
            </div>
            <div class="error-summary" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="index.php" class="button button-secondary">Back to registration</a>
        <?php else: ?>
            <div class="result-icon success-icon" aria-hidden="true">✓</div>
            <div class="form-header">
                <p class="eyebrow">REGISTRATION COMPLETE</p>
                <h1>Registration Successful!</h1>
                <p class="subtitle">Your student registration details are shown below.</p>
            </div>

            <section class="receipt" aria-labelledby="receipt-title">
                <h2 id="receipt-title">Student Registration Receipt</h2>
                <div class="receipt-row">
                    <strong>Full Name</strong><span><?= escape($data['name']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Email Address</strong><span><?= escape($data['email']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Mobile Number</strong><span><?= escape($data['phone']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Date of Birth</strong><span><?= escape($data['dob']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Gender</strong><span><?= escape($data['gender']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Selected Course</strong><span><?= escape($data['course']) ?></span>
                </div>
                <div class="receipt-row">
                    <strong>Address</strong><span><?= nl2br(escape($data['address'])) ?></span>
                </div>
            </section>

            <p class="privacy-note">This demo displays your registration but does not save it to a database or send it by email.</p>
            <div class="receipt-actions">
                <button type="button" class="button button-secondary" id="printBtn">Print receipt</button>
                <a href="index.php" class="button button-primary">Back to registration</a>
            </div>
        <?php endif; ?>
        <p class="footer-text">© <?= date('Y') ?> Student Online Registration System</p>
    </main>
</body>
</html>
