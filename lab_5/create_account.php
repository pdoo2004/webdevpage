<?php
require_once __DIR__ . '/db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.html');
    exit;
}

function field(array $data, string $key): string {
    return trim($data[$key] ?? '');
}

$firstName       = field($_POST, 'firstName');
$lastName        = field($_POST, 'lastName');
$email           = field($_POST, 'email');
$phone           = field($_POST, 'phone');
$address         = field($_POST, 'address');
$birthdate       = field($_POST, 'birthdate');
$password        = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

$errors = [];

if (strlen($firstName) < 2) {
    $errors[] = 'First name must be at least 2 characters long.';
}

if (strlen($lastName) < 2) {
    $errors[] = 'Last name must be at least 2 characters long.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (!preg_match('/^[\d\s\-()]{10,}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number (at least 10 digits).';
}

if (strlen($address) < 10) {
    $errors[] = 'Please enter a complete address.';
}

$birthdateObj = DateTime::createFromFormat('Y-m-d', $birthdate);
if (!$birthdateObj || $birthdateObj->format('Y-m-d') !== $birthdate) {
    $errors[] = 'Please enter a valid date of birth.';
} elseif ($birthdateObj > new DateTime()) {
    $errors[] = 'Date of birth cannot be in the future.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
}

// Only hit the database once the rest of the input is well-formed.
$conn = get_db_connection();

if (empty($errors) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare('SELECT user_id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'An account with that email address already exists.';
    }
    $stmt->close();
}

function render_page(string $title, string $bodyHtml): void {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($title) . ' - The Mystery Corner</title>
    <link rel="stylesheet" href="bookstore_style.css">
</head>
<body>
    <div class="container">
        <header>
            <a href="welcome.html" class="logo-section">
                <img src="bookimages/logo.png" alt="The Mystery Corner Logo" width="50" height="50" class="logo-image">
                <div class="logo-text">The Mystery Corner</div>
            </a>
        </header>
        <main>
            <section class="create-account-section">
' . $bodyHtml . '
            </section>
        </main>
        <footer>
            <div class="footer-left">&copy; 2026 The Mystery Corner. All rights reserved.</div>
        </footer>
    </div>
</body>
</html>';
}

function render_form(string $first, string $last, string $email, string $phone, string $address, string $birthdate): string {
    $f = htmlspecialchars($first);
    $l = htmlspecialchars($last);
    $e = htmlspecialchars($email);
    $p = htmlspecialchars($phone);
    $a = htmlspecialchars($address);
    $b = htmlspecialchars($birthdate);

    return '<form class="create-account-form" action="create_account.php" method="post">
        <div class="form-row">
            <div class="form-group">
                <label for="firstName">First Name *</label>
                <input type="text" id="firstName" name="firstName" value="' . $f . '" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name *</label>
                <input type="text" id="lastName" name="lastName" value="' . $l . '" required>
            </div>
        </div>
        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="' . $e . '" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" value="' . $p . '" required>
        </div>
        <div class="form-group">
            <label for="address">Address *</label>
            <textarea id="address" name="address" rows="3" required>' . $a . '</textarea>
        </div>
        <div class="form-group">
            <label for="birthdate">Date of Birth *</label>
            <input type="date" id="birthdate" name="birthdate" value="' . $b . '" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password *</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>
        </div>
        <button type="submit" class="create-account-btn">Create Account</button>
    </form>';
}

if (!empty($errors)) {
    $errorItems = '';
    foreach ($errors as $error) {
        $errorItems .= '<li>' . htmlspecialchars($error) . '</li>';
    }

    $body = '<h1>Create Your Account</h1>
        <div class="validation-message error-message">
            <p>Please fix the following before we can create your account:</p>
            <ul>' . $errorItems . '</ul>
        </div>
        ' . render_form($firstName, $lastName, $email, $phone, $address, $birthdate);

    render_page('Account Creation Failed', $body);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    'INSERT INTO users (first_name, last_name, email, phone, address, birthdate, password_hash)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('sssssss', $firstName, $lastName, $email, $phone, $address, $birthdate, $passwordHash);

if ($stmt->execute()) {
    $body = '<h1>Account Created!</h1>
        <div class="validation-message success-message">
            <p>Welcome, ' . htmlspecialchars($firstName) . '! Your account has been created successfully.</p>
        </div>
        <p class="login-link"><a href="welcome.html">Continue to The Mystery Corner</a></p>';
    render_page('Account Created', $body);
} else {
    $body = '<h1>Create Your Account</h1>
        <div class="validation-message error-message">
            <p>Something went wrong while saving your account. Please try again.</p>
        </div>
        ' . render_form($firstName, $lastName, $email, $phone, $address, $birthdate);
    render_page('Account Creation Failed', $body);
}

$stmt->close();
$conn->close();
