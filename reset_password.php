<?php
session_start();

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'aisolutions_db');

try {
    $pdo = new PDO("mysql:host=".DB_SERVER.";dbname=".DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: ".$e->getMessage());
}

$errors = [];
$success = '';
$showForm = false;

// Get token from URL
$token = $_GET['token'] ?? '';

if (!$token) {
    die("Invalid or missing token.");
}

// Check if token is valid and not expired
$stmt = $pdo->prepare("SELECT id, reset_expires FROM users WHERE reset_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Invalid token.");
}

if (strtotime($user['reset_expires']) < time()) {
    die("This reset link has expired. Please request a new one.");
}

$showForm = true;

function checkPasswordStrength($password) {
    $strength = 0;

    if (strlen($password) >= 8) $strength += 2;
    if (preg_match("/[A-Z]/", $password)) $strength += 2;
    if (preg_match("/[a-z]/", $password)) $strength += 2;
    if (preg_match("/[0-9]/", $password)) $strength += 2;
    if (preg_match("/[^A-Za-z0-9]/", $password)) $strength += 2;

    return $strength >= 8;
}

function hasPasswordBeenUsed($pdo, $user_id, $new_password) {
    $stmt = $pdo->prepare("SELECT password_hash FROM password_history WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $previousPasswords = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($previousPasswords as $hash) {
        if (password_verify($new_password, $hash)) {
            return true;
        }
    }

    // Also check the current password in the users table
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $currentPasswordHash = $stmt->fetchColumn();

    return password_verify($new_password, $currentPasswordHash);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($password) || empty($confirm_password)) {
        $errors[] = "Please fill in all password fields.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    } elseif (!checkPasswordStrength($password)) {
        $errors[] = "Password is too weak. Must be at least 8 characters and include uppercase, lowercase, number, and special character.";
    } elseif (hasPasswordBeenUsed($pdo, $user['id'], $password)) {
        $errors[] = "This password has been used before. Please choose a different password.";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Update password in users table and clear reset token
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $stmt->execute([$hashedPassword, $user['id']]);

        // Store the new password in password_history
        $stmt = $pdo->prepare("INSERT INTO password_history (user_id, password_hash) VALUES (?, ?)");
        $stmt->execute([$user['id'], $hashedPassword]);

        // Keep only the 5 most recent passwords in password_history
        $stmt = $pdo->prepare("DELETE FROM password_history WHERE user_id = ? AND id NOT IN (
            SELECT id FROM (
                SELECT id FROM password_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 5
            ) AS sub
        )");
        $stmt->execute([$user['id'], $user['id']]);

        $success = "Your password has been reset successfully. You can now <a href='admin.php'>login</a>.";
        $showForm = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h2>Reset Password</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($showForm): ?>
        <form method="post" action="">
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>