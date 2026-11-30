<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$fields = [
    'full_name' => 'Full name',
    'email' => 'Email address',
    'phone' => 'Phone number',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course of interest',
    'address' => 'Address',
];
$values = array_fill_keys(array_keys($fields), '');
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($submitted) {
    foreach ($fields as $key => $label) {
        $postedValue = $_POST[$key] ?? '';
        $values[$key] = is_string($postedValue) ? trim($postedValue) : '';
        if ($values[$key] === '') {
            $errors[$key] = $label . ' is required.';
        }
    }

    if (!isset($errors['email']) && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (!isset($errors['phone']) && !preg_match('/^[+0-9().\s-]{7,20}$/', $values['phone'])) {
        $errors['phone'] = 'Enter a valid phone number.';
    }

    if (!isset($errors['date_of_birth'])) {
        $birthDate = DateTime::createFromFormat('!Y-m-d', $values['date_of_birth']);
        if (
            !$birthDate
            || $birthDate->format('Y-m-d') !== $values['date_of_birth']
            || $birthDate > new DateTime('today')
        ) {
            $errors['date_of_birth'] = 'Enter a valid date of birth that is not in the future.';
        }
    }

    $allowedGenders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
    if (!isset($errors['gender']) && !in_array($values['gender'], $allowedGenders, true)) {
        $errors['gender'] = 'Choose one of the listed gender options.';
    }

    $allowedCourses = [
        'Computer Science',
        'Business Administration',
        'Engineering',
        'Arts and Humanities',
        'Other',
    ];
    if (!isset($errors['course']) && !in_array($values['course'], $allowedCourses, true)) {
        $errors['course'] = 'Choose one of the listed courses.';
    }

    if (!isset($errors['address'])) {
        $addressLength = preg_match_all('/./us', $values['address']);
        if ($addressLength === false || $addressLength > 300) {
            $errors['address'] = 'Address must be valid text of 300 characters or fewer.';
        }
    }
}

$hasErrors = count($errors) > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Complete the online student registration form.">
    <title>Student Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="page-shell">
        <section class="form-panel" aria-labelledby="page-title">
            <header class="page-header">
                <span class="eyebrow">APPLICATION PORTAL</span>
                <h1 id="page-title">Student registration</h1>
                <p>Share a few details to get started with your application.</p>
            </header>

            <?php if ($submitted && !$hasErrors): ?>
                <section class="result-card" aria-labelledby="success-title" aria-live="polite">
                    <div class="success-mark" aria-hidden="true">&#10003;</div>
                    <p class="eyebrow">SUBMISSION COMPLETE</p>
                    <h2 id="success-title">Thank you, <?= escape($values['full_name']) ?>!</h2>
                    <p class="result-intro">Your registration details have been received.</p>
                    <dl class="details-list">
                        <?php foreach ($fields as $key => $label): ?>
                            <div class="detail-row">
                                <dt><?= escape($label) ?></dt>
                                <dd><?= escape($values[$key]) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                    <a class="secondary-button" href="index.php">Submit another application</a>
                </section>
            <?php else: ?>
                <?php if ($hasErrors): ?>
                    <div class="error-summary" role="alert">
                        Please review the highlighted fields and try again.
                    </div>
                <?php endif; ?>

                <form id="registration-form" method="post" action="index.php" novalidate>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="full_name">Full name <span aria-hidden="true">*</span></label>
                            <input id="full_name" name="full_name" type="text" autocomplete="name"
                                   value="<?= escape($values['full_name']) ?>" aria-invalid="<?= isset($errors['full_name']) ? 'true' : 'false' ?>" required>
                            <?php if (isset($errors['full_name'])): ?>
                                <small class="field-error" id="error-full_name"><?= escape($errors['full_name']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="email">Email address <span aria-hidden="true">*</span></label>
                            <input id="email" name="email" type="email" autocomplete="email"
                                   value="<?= escape($values['email']) ?>" aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>" required>
                            <?php if (isset($errors['email'])): ?>
                                <small class="field-error" id="error-email"><?= escape($errors['email']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="phone">Phone number <span aria-hidden="true">*</span></label>
                            <input id="phone" name="phone" type="tel" autocomplete="tel"
                                   value="<?= escape($values['phone']) ?>" aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>" required>
                            <?php if (isset($errors['phone'])): ?>
                                <small class="field-error" id="error-phone"><?= escape($errors['phone']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="date_of_birth">Date of birth <span aria-hidden="true">*</span></label>
                            <input id="date_of_birth" name="date_of_birth" type="date"
                                   value="<?= escape($values['date_of_birth']) ?>" aria-invalid="<?= isset($errors['date_of_birth']) ? 'true' : 'false' ?>" required>
                            <?php if (isset($errors['date_of_birth'])): ?>
                                <small class="field-error" id="error-date_of_birth"><?= escape($errors['date_of_birth']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="gender">Gender <span aria-hidden="true">*</span></label>
                            <select id="gender" name="gender" aria-invalid="<?= isset($errors['gender']) ? 'true' : 'false' ?>" required>
                                <option value="">Select an option</option>
                                <?php foreach (['Female', 'Male', 'Non-binary', 'Prefer not to say'] as $option): ?>
                                    <option value="<?= escape($option) ?>" <?= $values['gender'] === $option ? 'selected' : '' ?>>
                                        <?= escape($option) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['gender'])): ?>
                                <small class="field-error" id="error-gender"><?= escape($errors['gender']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="course">Course of interest <span aria-hidden="true">*</span></label>
                            <select id="course" name="course" aria-invalid="<?= isset($errors['course']) ? 'true' : 'false' ?>" required>
                                <option value="">Select a course</option>
                                <?php foreach (['Computer Science', 'Business Administration', 'Engineering', 'Arts and Humanities', 'Other'] as $option): ?>
                                    <option value="<?= escape($option) ?>" <?= $values['course'] === $option ? 'selected' : '' ?>>
                                        <?= escape($option) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['course'])): ?>
                                <small class="field-error" id="error-course"><?= escape($errors['course']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-field full-width">
                            <label for="address">Address <span aria-hidden="true">*</span></label>
                            <textarea id="address" name="address" rows="3" maxlength="300"
                                      autocomplete="street-address" aria-invalid="<?= isset($errors['address']) ? 'true' : 'false' ?>" required><?= escape($values['address']) ?></textarea>
                            <div class="field-meta">
                                <?php if (isset($errors['address'])): ?>
                                    <small class="field-error" id="error-address"><?= escape($errors['address']) ?></small>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?>
                                <small id="address-count">0 / 300</small>
                            </div>
                        </div>
                    </div>

                    <p class="privacy-note">Your details are displayed after submission and are not stored.</p>
                    <button class="primary-button" type="submit">Submit application <span aria-hidden="true">&rarr;</span></button>
                </form>
            <?php endif; ?>
        </section>
        <footer class="page-footer">ONLINE APPLICATION FORM <span aria-hidden="true">&middot;</span> STUDENT SERVICES</footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
