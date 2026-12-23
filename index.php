<?php
declare(strict_types=1);
session_start();

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$errors = [];
$data = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'gender' => '',
    'course' => '',
    'address' => '',
    'terms' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $_) {
        $data[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if ($data['full_name'] === '') $errors['full_name'] = 'Please enter your full name.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['phone'])) $errors['phone'] = 'Enter a valid phone number.';
    if ($data['dob'] === '') $errors['dob'] = 'Please select your date of birth.';
    if (!in_array($data['gender'], ['Female', 'Male', 'Prefer not to say', 'Other'], true)) $errors['gender'] = 'Please select a gender option.';
    if (!in_array($data['course'], ['Web Development', 'Data Science', 'Cloud Computing', 'Cyber Security'], true)) $errors['course'] = 'Please select a course.';
    if ($data['address'] === '') $errors['address'] = 'Please enter your address.';
    if ($data['terms'] !== 'accepted') $errors['terms'] = 'You must confirm the declaration.';

    if (!$errors) {
        $_SESSION['registration'] = $data;
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?submitted=1');
        exit;
    }
}

$submitted = isset($_GET['submitted']) && isset($_SESSION['registration']);
$registration = $submitted ? $_SESSION['registration'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="script.js"></script>
</head>
<body>
<header class="site-header">
    <div class="brand"><span class="brand-mark">R</span> RegisterNow</div>
    <span class="header-note">Online application portal</span>
</header>

<main class="page-wrap">
<?php if ($submitted): ?>
    <section class="card confirmation">
        <div class="success-icon" aria-hidden="true">✓</div>
        <p class="eyebrow">APPLICATION RECEIVED</p>
        <h1>Thank you, <?= e($registration['full_name']) ?>!</h1>
        <p class="intro">Your registration details are displayed below. Please review them for accuracy.</p>
        <div class="details-grid">
            <div><span>Full name</span><strong><?= e($registration['full_name']) ?></strong></div>
            <div><span>Email address</span><strong><?= e($registration['email']) ?></strong></div>
            <div><span>Phone number</span><strong><?= e($registration['phone']) ?></strong></div>
            <div><span>Date of birth</span><strong><?= e($registration['dob']) ?></strong></div>
            <div><span>Gender</span><strong><?= e($registration['gender']) ?></strong></div>
            <div><span>Selected course</span><strong><?= e($registration['course']) ?></strong></div>
            <div class="full-width"><span>Address</span><strong><?= nl2br(e($registration['address'])) ?></strong></div>
        </div>
        <a class="button primary" href="<?= e(strtok($_SERVER['REQUEST_URI'], '?')) ?>">Submit another application</a>
        <p class="notice">Demo note: this sample displays the submission but does not store it in a database or email it.</p>
    </section>
<?php else: ?>
    <section class="intro-block">
        <p class="eyebrow">GET STARTED</p>
        <h1>Online Registration Form</h1>
        <p>Complete the details below to submit your application.</p>
    </section>

    <section class="card">
        <div class="form-heading">
            <div><h2>Applicant information</h2><p>Fields marked with <b>*</b> are required.</p></div>
            <span class="step-label">APPLICATION FORM</span>
        </div>

        <?php if ($errors): ?>
            <div class="alert" role="alert">Please correct the highlighted fields and submit again.</div>
        <?php endif; ?>

        <form id="registrationForm" method="post" action="" novalidate>
            <div class="form-grid">
                <div class="field">
                    <label for="full_name">Full name <b>*</b></label>
                    <input id="full_name" name="full_name" type="text" placeholder="Enter your full name" value="<?= e($data['full_name']) ?>" required>
                    <small class="error"><?= e($errors['full_name'] ?? '') ?></small>
                </div>
                <div class="field">
                    <label for="email">Email address <b>*</b></label>
                    <input id="email" name="email" type="email" placeholder="name@example.com" value="<?= e($data['email']) ?>" required>
                    <small class="error"><?= e($errors['email'] ?? '') ?></small>
                </div>
                <div class="field">
                    <label for="phone">Phone number <b>*</b></label>
                    <input id="phone" name="phone" type="tel" placeholder="+91 98765 43210" value="<?= e($data['phone']) ?>" required>
                    <small class="error"><?= e($errors['phone'] ?? '') ?></small>
                </div>
                <div class="field">
                    <label for="dob">Date of birth <b>*</b></label>
                    <input id="dob" name="dob" type="date" value="<?= e($data['dob']) ?>" required>
                    <small class="error"><?= e($errors['dob'] ?? '') ?></small>
                </div>
                <div class="field">
                    <label for="gender">Gender <b>*</b></label>
                    <select id="gender" name="gender" required>
                        <option value="">Select an option</option>
                        <?php foreach (['Female', 'Male', 'Prefer not to say', 'Other'] as $option): ?>
                            <option value="<?= e($option) ?>" <?= $data['gender'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="error"><?= e($errors['gender'] ?? '') ?></small>
                </div>
                <div class="field">
                    <label for="course">Course applying for <b>*</b></label>
                    <select id="course" name="course" required>
                        <option value="">Choose a course</option>
                        <?php foreach (['Web Development', 'Data Science', 'Cloud Computing', 'Cyber Security'] as $option): ?>
                            <option value="<?= e($option) ?>" <?= $data['course'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="error"><?= e($errors['course'] ?? '') ?></small>
                </div>
                <div class="field full-width">
                    <label for="address">Residential address <b>*</b></label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required><?= e($data['address']) ?></textarea>
                    <small class="error"><?= e($errors['address'] ?? '') ?></small>
                </div>
            </div>

            <label class="check-row">
                <input type="checkbox" name="terms" value="accepted" <?= $data['terms'] === 'accepted' ? 'checked' : '' ?>>
                <span>I confirm that the information provided is accurate. <b>*</b></span>
            </label>
            <small class="error terms-error"><?= e($errors['terms'] ?? '') ?></small>

            <div class="actions">
                <button type="reset" class="button secondary" id="clearButton">Clear form</button>
                <button type="submit" class="button primary">Submit application <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </section>
    <p class="footer-note">Your information is used for this demonstration only.</p>
<?php endif; ?>
</main>
</body>
</html>
