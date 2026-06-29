<?php
/**
 * Admin Login Page (admin/index.php)
 * Authenticates admin users using secure password hashing.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            // Fetch admin from database
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            // Verify password using bcrypt
            if ($admin && password_verify($password, $admin->password)) {
                // Set session variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin->id;
                $_SESSION['admin_email'] = $admin->email;

                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Server error. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio Dashboard</title>
    <!-- Bootstrap 5 CSS (Via CDN for ease of deployment in XAMPP) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #050806;
            --bg-card: #08110e;
            --green: #8cff00;
            --cyan: #19f4ff;
            --text: #eef7ef;
            --border: rgba(255, 255, 255, 0.08);
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
        }

        .login-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            max-width: 420px;
            width: 100%;
            padding: 2.5rem;
        }

        .logo-mark {
            display: inline-block;
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #000;
            font-weight: 800;
            padding: 8px 16px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1.5rem;
        }

        .form-control {
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.75rem 1rem;
        }

        .form-control:focus {
            background-color: rgba(255,255,255,0.05);
            border-color: var(--cyan);
            color: var(--text);
            box-shadow: 0 0 10px rgba(25, 244, 255, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--green), var(--cyan));
            border: 0;
            color: #000;
            font-weight: 600;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 244, 255, 0.4);
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #000;
        }

        .alert-danger {
            background-color: rgba(255, 95, 109, 0.1);
            border: 1px solid rgba(255, 95, 109, 0.2);
            color: #ff5f6d;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center">
            <span class="logo-mark">HD</span>
            <h4 class="mb-4">Portfolio Admin Panel</h4>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="mb-3">
                <label for="email" class="form-label">Admin Email</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="name@example.com" value="<?php echo isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : ''; ?>">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </form>
    </div>

</body>
</html>
