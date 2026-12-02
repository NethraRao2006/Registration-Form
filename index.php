<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$genders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
$courses = [
    'Computer Science',
    'Business Administration',
    'Engineering',
    'Arts and Humanities',
    'Other',
];
$qualifications = ['High school', 'Diploma', 'Undergraduate', 'Postgraduate', 'Other'];
$studyModes = ['On campus', 'Online', 'Hybrid'];
$interests = ['Artificial intelligence', 'Web development', 'Data science', 'Design', 'Entrepreneurship'];
$contactMethods = ['Email', 'Phone'];
$referralSources = ['Search engine', 'Social media', 'Friend or family', 'School or college', 'Other'];

$requiredFields = [
    'full_name' => 'Full name',
    'email' => 'Email address',
    'phone' => 'Phone number',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course of interest',
    'qualification' => 'Highest qualification',
    'study_mode' => 'Study format',
    'contact_method' => 'Preferred contact method',
    'address' => 'Address',
];
$displayFields = [
    'full_name' => 'Full name',
    'email' => 'Email address',
    'phone' => 'Phone number',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'address' => 'Address',
    'course' => 'Course of interest',
    'qualification' => 'Highest qualification',
    'study_mode' => 'Study format',
    'interests' => 'Areas of interest',
    'referral_source' => 'How you heard about us',
    'contact_method' => 'Preferred contact method',
    'notes' => 'Additional information',
    'consent' => 'Privacy acknowledgement',
];
$scalarFields = array_keys($displayFields);
$values = array_fill_keys($scalarFields, '');
$values['interests'] = [];
$values['consent'] = false;
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$today = (new DateTime('today'))->format('Y-m-d');

if ($submitted) {
    foreach ($scalarFields as $key) {
        if (in_array($key, ['interests', 'consent'], true)) {
            continue;
        }
        $postedValue = $_POST[$key] ?? '';
        $values[$key] = is_string($postedValue) ? trim($postedValue) : '';
    }

    foreach ($requiredFields as $key => $label) {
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

    if (!isset($errors['gender']) && !in_array($values['gender'], $genders, true)) {
        $errors['gender'] = 'Choose one of the listed options.';
    }

    if (!isset($errors['course']) && !in_array($values['course'], $courses, true)) {
        $errors['course'] = 'Choose one of the listed courses.';
    }

    if (!isset($errors['qualification']) && !in_array($values['qualification'], $qualifications, true)) {
        $errors['qualification'] = 'Choose one of the listed options.';
    }

    if (!isset($errors['study_mode']) && !in_array($values['study_mode'], $studyModes, true)) {
        $errors['study_mode'] = 'Choose one of the listed study formats.';
    }

    if (!isset($errors['contact_method']) && !in_array($values['contact_method'], $contactMethods, true)) {
        $errors['contact_method'] = 'Choose one of the listed contact methods.';
    }

    $postedInterests = $_POST['interests'] ?? [];
    if (!is_array($postedInterests)) {
        $errors['interests'] = 'Choose valid areas of interest.';
    } else {
        foreach ($postedInterests as $interest) {
            if (!is_string($interest) || !in_array($interest, $interests, true)) {
                $errors['interests'] = 'Choose valid areas of interest.';
                continue;
            }
            $values['interests'][] = $interest;
        }
        $values['interests'] = array_values(array_unique($values['interests']));
    }

    if ($values['referral_source'] !== '' && !in_array($values['referral_source'], $referralSources, true)) {
        $errors['referral_source'] = 'Choose one of the listed options.';
    }

    if (!isset($errors['address'])) {
        $addressLength = preg_match_all('/./us', $values['address']);
        if ($addressLength === false || $addressLength > 300) {
            $errors['address'] = 'Address must be valid text of 300 characters or fewer.';
        }
    }

    if (!isset($errors['notes'])) {
        $notesLength = preg_match_all('/./us', $values['notes']);
        if ($notesLength === false || $notesLength > 500) {
            $errors['notes'] = 'Additional information must be valid text of 500 characters or fewer.';
        }
    }

    $values['consent'] = isset($_POST['consent']) && $_POST['consent'] === '1';
    if (!$values['consent']) {
        $errors['consent'] = 'Please confirm the privacy acknowledgement to continue.';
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
    <link rel="stylesheet" href="styles.css?v=5">
</head>
<body>
    <main class="page-shell">
        <section class="form-panel" aria-labelledby="page-title">
            <header class="page-header">
                <span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span>
                <h1 id="page-title">Student Registration Form</h1>
                <p>Tell us a little about yourself and what you would like to study.</p>
                <div class="form-note"><span class="note-dot" aria-hidden="true"></span> A few minutes to complete <span aria-hidden="true">&middot;</span> No account needed</div>
            </header>

            <?php if ($submitted && !$hasErrors): ?>
                <section class="result-card" aria-labelledby="success-title" aria-live="polite">
                    <div class="success-mark" aria-hidden="true">&#10003;</div>
                    <p class="eyebrow">APPLICATION RECEIVED</p>
                    <h2 id="success-title">You're on your way, <?= escape($values['full_name']) ?>.</h2>
                    <p class="result-intro">Here is a summary of the information you submitted.</p>
                    <dl class="details-list">
                        <?php foreach ($displayFields as $key => $label): ?>
                            <?php
                            $displayValue = $values[$key];
                            if ($key === 'interests') {
                                $displayValue = $values['interests'] ? implode(', ', $values['interests']) : 'None selected';
                            } elseif ($key === 'consent') {
                                $displayValue = $values['consent'] ? 'Acknowledged' : 'Not acknowledged';
                            }
                            ?>
                            <div class="detail-row">
                                <dt><?= escape($label) ?></dt>
                                <dd><?= escape($displayValue) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                    <a class="secondary-button" href="index.php">Start a new application <span aria-hidden="true">&rarr;</span></a>
                </section>
            <?php else: ?>
                <?php if ($hasErrors): ?>
                    <div class="error-summary" role="alert">
                        Please review the highlighted fields and try again.
                    </div>
                <?php endif; ?>

                <form id="registration-form" method="post" action="index.php" novalidate>
                    <section class="form-section" aria-labelledby="personal-title">
                        <div class="section-heading">
                            <span class="section-number">01</span>
                            <div>
                                <h2 id="personal-title">About you</h2>
                                <p>Your contact details and basic information.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-field">
                                <label for="full_name">Full name <span aria-hidden="true">*</span></label>
                                <input id="full_name" name="full_name" type="text" autocomplete="name"
                                       placeholder="e.g. Alex Morgan" value="<?= escape($values['full_name']) ?>"
                                       aria-invalid="<?= isset($errors['full_name']) ? 'true' : 'false' ?>" required>
                                <?php if (isset($errors['full_name'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['full_name']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="email">Email address <span aria-hidden="true">*</span></label>
                                <input id="email" name="email" type="email" autocomplete="email"
                                       placeholder="you@example.com" value="<?= escape($values['email']) ?>"
                                       aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['email']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="phone">Phone number <span aria-hidden="true">*</span></label>
                                <input id="phone" name="phone" type="tel" autocomplete="tel"
                                       placeholder="+1 (555) 000-0000" value="<?= escape($values['phone']) ?>"
                                       aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>" required>
                                <?php if (isset($errors['phone'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['phone']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="date_of_birth">Date of birth <span aria-hidden="true">*</span></label>
                                <input id="date_of_birth" name="date_of_birth" type="date" max="<?= escape($today) ?>"
                                       autocomplete="bday" value="<?= escape($values['date_of_birth']) ?>"
                                       aria-invalid="<?= isset($errors['date_of_birth']) ? 'true' : 'false' ?>" required>
                                <?php if (isset($errors['date_of_birth'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['date_of_birth']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="gender">Gender <span aria-hidden="true">*</span></label>
                                <select id="gender" name="gender" aria-invalid="<?= isset($errors['gender']) ? 'true' : 'false' ?>" required>
                                    <option value="">Choose an option</option>
                                    <?php foreach ($genders as $option): ?>
                                        <option value="<?= escape($option) ?>" <?= $values['gender'] === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['gender'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['gender']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field full-width">
                                <label for="address">Home address <span aria-hidden="true">*</span></label>
                                <textarea id="address" name="address" rows="3" maxlength="300" autocomplete="street-address"
                                          placeholder="Street, city, and postal code"
                                          aria-invalid="<?= isset($errors['address']) ? 'true' : 'false' ?>" required><?= escape($values['address']) ?></textarea>
                                <div class="field-meta">
                                    <?php if (isset($errors['address'])): ?>
                                        <small class="field-error server-error"><?= escape($errors['address']) ?></small>
                                    <?php else: ?>
                                        <span></span>
                                    <?php endif; ?>
                                    <small id="address-count">0 / 300</small>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="form-section" aria-labelledby="study-title">
                        <div class="section-heading">
                            <span class="section-number">02</span>
                            <div>
                                <h2 id="study-title">Your study plan</h2>
                                <p>Choose a course and the way you would like to learn.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-field">
                                <label for="course">Course of interest <span aria-hidden="true">*</span></label>
                                <select id="course" name="course" aria-invalid="<?= isset($errors['course']) ? 'true' : 'false' ?>" required>
                                    <option value="">Choose a course</option>
                                    <?php foreach ($courses as $option): ?>
                                        <option value="<?= escape($option) ?>" <?= $values['course'] === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['course'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['course']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="qualification">Highest qualification <span aria-hidden="true">*</span></label>
                                <select id="qualification" name="qualification" aria-invalid="<?= isset($errors['qualification']) ? 'true' : 'false' ?>" required>
                                    <option value="">Choose an option</option>
                                    <?php foreach ($qualifications as $option): ?>
                                        <option value="<?= escape($option) ?>" <?= $values['qualification'] === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['qualification'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['qualification']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field full-width">
                                <fieldset class="choice-fieldset" aria-invalid="<?= isset($errors['study_mode']) ? 'true' : 'false' ?>">
                                    <legend>Study format <span aria-hidden="true">*</span></legend>
                                    <div class="choice-options three-up">
                                        <?php foreach ($studyModes as $option): ?>
                                            <label class="choice-card">
                                                <input type="radio" name="study_mode" value="<?= escape($option) ?>" <?= $values['study_mode'] === $option ? 'checked' : '' ?> required>
                                                <span><?= escape($option) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>
                                <?php if (isset($errors['study_mode'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['study_mode']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <section class="form-section" aria-labelledby="more-title">
                        <div class="section-heading">
                            <span class="section-number">03</span>
                            <div>
                                <h2 id="more-title">A little more</h2>
                                <p>Help us personalize your application experience.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-field full-width">
                                <fieldset class="choice-fieldset" aria-invalid="<?= isset($errors['interests']) ? 'true' : 'false' ?>">
                                    <legend>What are you interested in? <span class="optional-label">Select any</span></legend>
                                    <div class="choice-options interest-grid">
                                        <?php foreach ($interests as $option): ?>
                                            <label class="choice-card checkbox-card">
                                                <input type="checkbox" name="interests[]" value="<?= escape($option) ?>" <?= in_array($option, $values['interests'], true) ? 'checked' : '' ?>>
                                                <span><?= escape($option) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>
                                <?php if (isset($errors['interests'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['interests']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <label for="referral_source">How did you hear about us?</label>
                                <select id="referral_source" name="referral_source" aria-invalid="<?= isset($errors['referral_source']) ? 'true' : 'false' ?>">
                                    <option value="">Choose an option</option>
                                    <?php foreach ($referralSources as $option): ?>
                                        <option value="<?= escape($option) ?>" <?= $values['referral_source'] === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['referral_source'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['referral_source']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field">
                                <fieldset class="choice-fieldset" aria-invalid="<?= isset($errors['contact_method']) ? 'true' : 'false' ?>">
                                    <legend>Preferred contact method <span aria-hidden="true">*</span></legend>
                                    <div class="choice-options two-up">
                                        <?php foreach ($contactMethods as $option): ?>
                                            <label class="choice-card">
                                                <input type="radio" name="contact_method" value="<?= escape($option) ?>" <?= $values['contact_method'] === $option ? 'checked' : '' ?> required>
                                                <span><?= escape($option) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>
                                <?php if (isset($errors['contact_method'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['contact_method']) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-field full-width">
                                <label for="notes">Anything else you would like us to know? <span class="optional-label">Optional</span></label>
                                <textarea id="notes" name="notes" rows="3" maxlength="500"
                                          placeholder="Share any questions or additional context..."><?= escape($values['notes']) ?></textarea>
                                <?php if (isset($errors['notes'])): ?>
                                    <small class="field-error server-error"><?= escape($errors['notes']) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <div class="consent-area">
                        <label class="consent-card">
                            <input id="consent" name="consent" type="checkbox" value="1" <?= $values['consent'] ? 'checked' : '' ?> aria-invalid="<?= isset($errors['consent']) ? 'true' : 'false' ?>" required>
                            <span>I confirm that the information above is accurate and understand that this demo does not store my details.</span>
                        </label>
                        <?php if (isset($errors['consent'])): ?>
                            <small class="field-error server-error"><?= escape($errors['consent']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button class="reset-button" type="reset">Clear form</button>
                        <button class="primary-button" type="submit">Submit application <span aria-hidden="true">&rarr;</span></button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
        <footer class="page-footer">STUDENT APPLICATION <span aria-hidden="true">&middot;</span> YOUR FUTURE, YOUR WAY</footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
