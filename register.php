<?php
require_once 'config/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $sex = $_POST['sex'];

    // File Upload Logic
    $profile_pic = 'default_avatar.png'; // Fallback
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $uploadIndex = 'assets/uploads/';
        if (!is_dir($uploadIndex))
            mkdir($uploadIndex, 0777, true);

        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array(strtolower($ext), $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadIndex . $new_name)) {
                $profile_pic = $new_name;
            }
        }
    }

    if (empty($first_name) || empty($username) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->rowCount() > 0) {
            $error = "Username already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $sql = "INSERT INTO users (first_name, last_name, sex, username, password, email, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$first_name, $last_name, $sex, $username, $hash, $email, $profile_pic]);
                $success = "Registration successful! You can now <a href='login.php'>Login</a>.";
            } catch (PDOException $e) {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - Dugsiga Manager</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: var(--background);
        }

        .register-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-card">
            <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary);">Create Account</h2>

            <?php if ($error): ?>
                <div class="badge-danger" style="display: block; padding: 1rem; margin-bottom: 1rem;">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="badge-success" style="display: block; padding: 1rem; margin-bottom: 1rem;">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" name="profile_pic" class="form-control" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="form-label">Gender</label>
                    <select name="sex" class="form-control">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary"
                    style="width: 100%; justify-content: center; margin-top: 1rem;">Register</button>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                    Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 500;">Login
                        here</a>
                </p>
            </form>
        </div>
    </div>
</body>

</html>