<?php
declare(strict_types=1);

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function posted_value(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? trim($_POST[$key])
        : '';
}

$programs = [
    'computer-science' => 'Computer Science',
    'business' => 'Business Administration',
    'design' => 'Graphic Design',
    'other' => 'Other',
];
$genders = [
    'woman' => 'Female',
    'man' => 'Male',
    
  
];
$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'date_of_birth' => '',
    'gender' => '',
    'program' => '',
    'qualification' => '',
    'address' => '',
];
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$success = false;

if ($submitted) {
    foreach ($values as $key => $unused) {
        $values[$key] = posted_value($key);
    }

    if ($values['full_name'] === '' || strlen($values['full_name']) > 100) {
        $errors['full_name'] = 'Enter your name (up to 100 characters).';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $values['phone'])) {
        $errors['phone'] = 'Enter a phone number with exactly 10 digits.';
    }

    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['date_of_birth']);
    $dateErrors = DateTimeImmutable::getLastErrors();
    if (
        !$birthDate
        || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        || $birthDate->format('Y-m-d') !== $values['date_of_birth']
        || $birthDate > new DateTimeImmutable('today')
    ) {
        $errors['date_of_birth'] = 'Enter a valid date of birth that is not in the future.';
    }

    if (!array_key_exists($values['gender'], $genders)) {
        $errors['gender'] = 'Choose an option.';
    }
    if (!array_key_exists($values['program'], $programs)) {
        $errors['program'] = 'Choose a program.';
    }
    if ($values['qualification'] === '' || strlen($values['qualification']) > 120) {
        $errors['qualification'] = 'Enter your highest qualification (up to 120 characters).';
    }
    if ($values['address'] === '' || strlen($values['address']) > 500) {
        $errors['address'] = 'Enter your address (up to 500 characters).';
    }
    if (posted_value('terms') !== '1') {
        $errors['terms'] = 'Please confirm that the information is accurate.';
    }

    $success = count($errors) === 0;
}

function field_error(array $errors, string $key): string
{
    return isset($errors[$key])
        ? '<span class="field-error" id="' . escape_html($key) . '-error">' . escape_html($errors[$key]) . '</span>'
        : '';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Complete the online application and registration form.">
    <title><?= $success ? 'Application received' : 'Application &amp; Registration' ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="SMVITM home">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span>SMVITM</span>
        </a>
        <span class="header-note">Admissions &middot; <?= date('Y') ?></span>
    </header>

    <main class="page-shell">
        <?php if ($success): ?>
            <section class="receipt-card" aria-labelledby="receipt-title">
                <div class="success-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m6 12.5 4 4L18.5 8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <p class="eyebrow">Submission complete</p>
                <h1 id="receipt-title">Application received</h1>
                <p class="receipt-intro">Thank you, <?= escape_html($values['full_name']) ?>. Your registration details are shown below.</p>

                <div class="receipt-grid">
                    <div class="receipt-item">
                        <span class="receipt-label">Full name</span>
                        <span class="receipt-value"><?= escape_html($values['full_name']) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Email address</span>
                        <span class="receipt-value"><?= escape_html($values['email']) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Phone number</span>
                        <span class="receipt-value"><?= escape_html($values['phone']) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Date of birth</span>
                        <span class="receipt-value"><?= escape_html($values['date_of_birth']) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Gender</span>
                        <span class="receipt-value"><?= escape_html($genders[$values['gender']]) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Area of interest</span>
                        <span class="receipt-value"><?= escape_html($programs[$values['program']]) ?></span>
                    </div>
                    <div class="receipt-item">
                        <span class="receipt-label">Highest qualification</span>
                        <span class="receipt-value"><?= escape_html($values['qualification']) ?></span>
                    </div>
                    <div class="receipt-item receipt-item-wide">
                        <span class="receipt-label">Address</span>
                        <span class="receipt-value"><?= nl2br(escape_html($values['address'])) ?></span>
                    </div>
                </div>

                <div class="receipt-actions no-print">
                    <button class="button button-primary" type="button" onclick="window.print()">Print application</button>
                    <a class="button button-secondary" href="index.php">Submit another</a>
                </div>
            </section>
        <?php else: ?>
            <div class="intro">
                <p class="eyebrow">Your next chapter starts here</p>
                <h1>Application &amp; Registration</h1>
                <p class="intro-copy">Tell us a little about yourself and the program you are interested in. It takes about 3 minutes.</p>
            </div>

            <section class="form-card" aria-labelledby="form-title">
                <div class="form-card-header">
                    <div>
                        <h2 id="form-title">Applicant information</h2>
                        <p>Fields marked <span class="required-mark">*</span> are required.</p>
                    </div>
                    <span class="secure-note"><span aria-hidden="true">●</span> Secure form</span>
                </div>

                <?php if ($errors): ?>
                    <div class="error-summary" role="alert" aria-live="polite">
                        <strong>Please review your information.</strong>
                        <span>Correct the highlighted fields and submit again.</span>
                    </div>
                <?php endif; ?>

                <div class="progress-wrap" aria-live="polite">
                    <div class="progress-copy">
                        <span>Form progress</span>
                        <span id="progress-label">0% complete</span>
                    </div>
                    <div class="progress-track" role="progressbar" aria-label="Form completion" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <span class="progress-fill"></span>
                    </div>
                </div>

                <form method="post" action="index.php" id="registration-form">
                    <div class="form-grid">
                        <div class="field">
                            <label for="full_name">Full name <span class="required-mark">*</span></label>
                            <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" placeholder="e.g. Alex Morgan" value="<?= escape_html($values['full_name']) ?>" required aria-describedby="<?= isset($errors['full_name']) ? 'full_name-error' : '' ?>">
                            <?= field_error($errors, 'full_name') ?>
                        </div>
                        <div class="field">
                            <label for="email">Email address <span class="required-mark">*</span></label>
                            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="you@example.com" value="<?= escape_html($values['email']) ?>" required aria-describedby="<?= isset($errors['email']) ? 'email-error' : '' ?>">
                            <?= field_error($errors, 'email') ?>
                        </div>
                        <div class="field">
                            <label for="phone">Phone number <span class="required-mark">*</span></label>
                            <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit phone number" value="<?= escape_html($values['phone']) ?>" required aria-describedby="<?= isset($errors['phone']) ? 'phone-error' : '' ?>">
                            <?= field_error($errors, 'phone') ?>
                        </div>
                        <div class="field">
                            <label for="date_of_birth">Date of birth <span class="required-mark">*</span></label>
                            <input id="date_of_birth" name="date_of_birth" type="date" autocomplete="bday" max="<?= date('Y-m-d') ?>" value="<?= escape_html($values['date_of_birth']) ?>" required aria-describedby="<?= isset($errors['date_of_birth']) ? 'date_of_birth-error' : '' ?>">
                            <?= field_error($errors, 'date_of_birth') ?>
                        </div>
                        <div class="field">
                            <label for="gender">Gender <span class="required-mark">*</span></label>
                            <select id="gender" name="gender" required aria-describedby="<?= isset($errors['gender']) ? 'gender-error' : '' ?>">
                                <option value="">Select an option</option>
                                <?php foreach ($genders as $key => $label): ?>
                                    <option value="<?= escape_html($key) ?>" <?= $values['gender'] === $key ? 'selected' : '' ?>><?= escape_html($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= field_error($errors, 'gender') ?>
                        </div>
                        <div class="field">
                            <label for="program">Program of interest <span class="required-mark">*</span></label>
                            <select id="program" name="program" required aria-describedby="<?= isset($errors['program']) ? 'program-error' : '' ?>">
                                <option value="">Select a program</option>
                                <?php foreach ($programs as $key => $label): ?>
                                    <option value="<?= escape_html($key) ?>" <?= $values['program'] === $key ? 'selected' : '' ?>><?= escape_html($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= field_error($errors, 'program') ?>
                        </div>
                        <div class="field field-full">
                            <label for="qualification">Highest qualification <span class="required-mark">*</span></label>
                            <input id="qualification" name="qualification" type="text" maxlength="120" placeholder="e.g. High school diploma" value="<?= escape_html($values['qualification']) ?>" required aria-describedby="<?= isset($errors['qualification']) ? 'qualification-error' : '' ?>">
                            <?= field_error($errors, 'qualification') ?>
                        </div>
                        <div class="field field-full">
                            <label for="address">Home address <span class="required-mark">*</span></label>
                            <textarea id="address" name="address" rows="3" maxlength="500" autocomplete="street-address" placeholder="Street, city, state / province, postal code" required aria-describedby="<?= isset($errors['address']) ? 'address-error' : '' ?>"><?= escape_html($values['address']) ?></textarea>
                            <?= field_error($errors, 'address') ?>
                        </div>
                    </div>

                    <div class="consent-row">
                        <input id="terms" name="terms" type="checkbox" value="1" <?= posted_value('terms') === '1' ? 'checked' : '' ?> required aria-describedby="<?= isset($errors['terms']) ? 'terms-error' : '' ?>">
                        <label for="terms">I confirm that the information provided is accurate and complete. <span class="required-mark">*</span></label>
                    </div>
                    <?= field_error($errors, 'terms') ?>

                    <div class="form-actions">
                        <button class="button button-secondary" type="reset">Clear form</button>
                        <button class="button button-primary" type="submit">Submit application <span aria-hidden="true">&rarr;</span></button>
                    </div>
                    <p class="privacy-note">Your information is used only to process this application.</p>
                </form>
            </section>
            <p class="page-footer">Need help? <a href="mailto:admissions@example.com">Contact admissions</a></p>
        <?php endif; ?>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>
