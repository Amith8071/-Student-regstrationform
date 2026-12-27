<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>Student Online Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <main class="container">
        <div class="form-header">
            <span class="brand-mark" aria-hidden="true">S</span>
            <p class="eyebrow">STUDENT PORTAL</p>
            <h1>Student Registration</h1>
            <p class="subtitle">Complete the form below to register online</p>
        </div>

        <form id="registrationForm" action="process.php" method="POST" novalidate>
            <div class="form-grid">
                <div class="form-group field-wide">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" autocomplete="name" maxlength="100" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" autocomplete="email" maxlength="254" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Mobile Number</label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel-national" inputmode="numeric" maxlength="10" placeholder="Enter 10-digit mobile number" pattern="[0-9]{10}" aria-describedby="phone-help" required>
                    <small id="phone-help" class="field-help">Use 10 digits, without spaces or country code.</small>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" autocomplete="bday" max="<?= date('Y-m-d') ?>" required>
                </div>

                <fieldset class="form-group gender-group">
                    <legend>Gender</legend>
                    <div class="gender-options">
                        <label class="radio-option"><input type="radio" name="gender" value="Male" required><span>Male</span></label>
                        <label class="radio-option"><input type="radio" name="gender" value="Female"><span>Female</span></label>
                        <label class="radio-option"><input type="radio" name="gender" value="Other"><span>Other</span></label>
                    </div>
                </fieldset>

                <div class="form-group field-wide">
                    <label for="course">Select Course</label>
                    <select id="course" name="course" required>
                        <option value="">-- Select Course --</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Science">Information Science</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Mechanical">Mechanical</option>
                        <option value="Civil">Civil</option>
                    </select>
                </div>

                <div class="form-group field-wide">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" autocomplete="street-address" placeholder="Enter your full address" rows="4" maxlength="1000" required></textarea>
                </div>
            </div>

            <button type="submit" id="submitBtn" class="button button-primary">
                <span>Submit Registration</span>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M4.5 10h11m0 0-4.5-4.5M15.5 10 11 14.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <p class="privacy-note">Your details are displayed in a confirmation and are not saved by this demo.</p>
        </form>

        <p class="footer-text">© <?= date('Y') ?> Student Online Registration System</p>
    </main>
</body>
</html>
