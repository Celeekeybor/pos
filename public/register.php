<?php
// public/register.php
session_start();
require_once '../config/db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = filter_input(INPUT_POST, 'company_name', FILTER_SANITIZE_STRING);
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $category_name = filter_input(INPUT_POST, 'category_name', FILTER_SANITIZE_STRING);
    $category_description = filter_input(INPUT_POST, 'category_description', FILTER_SANITIZE_STRING);

    // Server-side validation
    if (empty($company_name)) $errors[] = "Company name is required.";
    if (empty($first_name)) $errors[] = "First name is required.";
    if (empty($last_name)) $errors[] = "Last name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($password) || strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
    if (empty($category_name)) $errors[] = "Business category is required.";
    if (empty($category_description)) $errors[] = "Category description is required.";

    // Check for unique email
    if (!empty($email)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Email is already registered.";
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Insert company
            $stmt = $pdo->prepare("INSERT INTO companies (name, created_at) VALUES (?, NOW())");
            $stmt->execute([$company_name]);
            $company_id = $pdo->lastInsertId();

            // Insert branch (headquarters)
            $stmt = $pdo->prepare("INSERT INTO branches (company_id, name, is_hq, created_at) VALUES (?, ?, TRUE, NOW())");
            $stmt->execute([$company_id, "$company_name HQ"]);
            $branch_id = $pdo->lastInsertId();

            // Insert admin user
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (company_id, branch_id, first_name, last_name, email, phone, password, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'admin', NOW())");
            $stmt->execute([$company_id, $branch_id, $first_name, $last_name, $email, $phone, $hashed_password]);

            // Insert initial business category
            $stmt = $pdo->prepare("INSERT INTO categories (company_id, name, description, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$company_id, $category_name, $category_description]);

            // Insert default loyalty rules
            $loyalty_rules = [
                ['earn', 'points_per_dollar', '1', 'Earn 1 point for every dollar spent'],
                ['tier_upgrade', 'bronze_to_silver', '1000', 'Upgrade to Silver tier at 1000 points'],
                ['tier_upgrade', 'silver_to_gold', '5000', 'Upgrade to Gold tier at 5000 points']
            ];
            $stmt = $pdo->prepare("INSERT INTO loyalty_rules (company_id, rule_type, rule_key, rule_value, description, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            foreach ($loyalty_rules as $rule) {
                $stmt->execute([$company_id, $rule[0], $rule[1], $rule[2], $rule[3]]);
            }

            $pdo->commit();
            $success = "Registration successful! You can now log in.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Registration failed. Please try again. Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Click POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        .auth-container { display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 20px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); padding: 2.5rem; max-width: 800px; width: 100%; border: 1px solid rgba(255, 255, 255, 0.2); }
        .auth-header { text-align: center; margin-bottom: 2rem; }
        .auth-logo { width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); }
        .auth-logo i { color: white; font-size: 2rem; }
        .auth-title { color: #2d3748; font-weight: 700; font-size: 1.8rem; margin-bottom: 0.5rem; }
        .auth-subtitle { color: #718096; font-size: 1rem; }
        .form-floating { margin-bottom: 1.5rem; position: relative; }
        .form-control, .form-select { border: 2px solid #e2e8f0; border-radius: 12px; padding: 1rem; font-size: 1rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8); }
        .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); background: white; }
        .btn-register { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 1rem; font-weight: 600; font-size: 1.1rem; width: 100%; color: white; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4); color: white; }
        .btn-register:focus { box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.5); color: white; }
        .auth-link { text-align: center; margin-top: 1rem; }
        .auth-link p { color: #718096; margin-bottom: 0.5rem; }
        .auth-link a { color: #667eea; text-decoration: none; font-weight: 600; padding: 0.5rem 1rem; border: 2px solid #667eea; border-radius: 12px; transition: all 0.3s ease; display: inline-block; }
        .auth-link a:hover { color: #764ba2; background: rgba(102, 126, 234, 0.1); border-color: #764ba2; }
        .alert { border: none; border-radius: 12px; font-weight: 500; margin-bottom: 1.5rem; }
        .alert-danger { background: rgba(239, 68, 68, 0.1); color: #dc2626; border-left: 4px solid #dc2626; }
        .alert-success { background: rgba(34, 197, 94, 0.1); color: #16a34a; border-left: 4px solid #16a34a; }
        .password-toggle { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #718096; cursor: pointer; }
        .password-toggle:hover { color: #667eea; }
        @media (max-width: 768px) { .auth-card { padding: 1.5rem; margin: 10px; } .auth-title { font-size: 1.5rem; } }
        .modal { display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
        .modal-content { background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 70%; max-width: 500px; border-radius: 10px; text-align: center; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover, .close:focus { color: black; text-decoration: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo"><i class="fas fa-store"></i></div>
                <h1 class="auth-title">Register</h1>
                <p class="auth-subtitle">Start your POS journey today</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div id="successModal" class="modal">
                    <div class="modal-content">
                        <span class="close">&times;</span>
                        <i class="fas fa-check-circle me-2" style="color: #16a34a; font-size: 2rem;"></i>
                        <p style="color: #16a34a; font-weight: 600;"><?php echo htmlspecialchars($success); ?></p>
                        <a href="login.php" class="btn btn-sm btn-outline-success mt-3"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                    </div>
                </div>
                <script>
                    // Show modal on success
                    document.getElementById('successModal').style.display = 'block';
                    // Close modal when clicking the close button
                    document.querySelector('.close').onclick = function() {
                        document.getElementById('successModal').style.display = 'none';
                    };
                    // Close modal when clicking outside
                    window.onclick = function(event) {
                        if (event.target == document.getElementById('successModal')) {
                            document.getElementById('successModal').style.display = 'none';
                        }
                    };
                </script>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php">
                <div class="form-floating"><input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo htmlspecialchars($company_name ?? ''); ?>" placeholder="Company Name" required><label for="company_name"><i class="fas fa-building me-2"></i>Company Name</label></div>
                <div class="form-floating"><input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first_name ?? ''); ?>" placeholder="First Name" required><label for="first_name"><i class="fas fa-user me-2"></i>First Name</label></div>
                <div class="form-floating"><input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>" placeholder="Last Name" required><label for="last_name"><i class="fas fa-user me-2"></i>Last Name</label></div>
                <div class="form-floating"><input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" placeholder="name@example.com" required><label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label></div>
                <div class="form-floating"><input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" placeholder="Phone Number"><label for="phone"><i class="fas fa-phone me-2"></i>Phone Number</label></div>
                <div class="form-floating position-relative"><input type="password" class="form-control" id="password" name="password" placeholder="Password" required><label for="password"><i class="fas fa-lock me-2"></i>Password</label><button type="button" class="password-toggle" onclick="togglePassword()"><i class="fas fa-eye" id="toggleIcon"></i></button></div>
                <div class="form-floating position-relative"><input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required><label for="confirm_password"><i class="fas fa-lock me-2"></i>Confirm Password</label><button type="button" class="password-toggle" onclick="toggleConfirmPassword()"><i class="fas fa-eye" id="confirmToggleIcon"></i></button></div>
                <div class="form-floating"><input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo htmlspecialchars($category_name ?? ''); ?>" placeholder="Business Category (e.g., Hardware, Bookshop)" required><label for="category_name"><i class="fas fa-tags me-2"></i>Business Category (e.g., Hardware, Bookshop)</label></div>
                <div class="form-floating"><input type="text" class="form-control" id="category_description" name="category_description" value="<?php echo htmlspecialchars($category_description ?? ''); ?>" placeholder="Category Description"><label for="category_description"><i class="fas fa-info-circle me-2"></i>Category Description</label></div>
                <button type="submit" class="btn btn-register">Register</button>
            </form>

            <div class="auth-link">
                <p>Already have an account</p>
                <a href="login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../public/js/auth.js"></script>
    <script>
        function togglePassword() { const field = document.getElementById('password'); const icon = document.getElementById('toggleIcon'); field.type = field.type === 'password' ? 'text' : 'password'; icon.classList.toggle('fa-eye'); icon.classList.toggle('fa-eye-slash'); }
        function toggleConfirmPassword() { const field = document.getElementById('confirm_password'); const icon = document.getElementById('confirmToggleIcon'); field.type = field.type === 'password' ? 'text' : 'password'; icon.classList.toggle('fa-eye'); icon.classList.toggle('fa-eye-slash'); }
    </script>
</body>
</html>