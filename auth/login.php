<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) $errors[] = "Email & password wajib diisi.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;

            if ($user['role'] === 'anggota') {
                header("Location: /touringfund/pages/dashboard.php");
            } elseif ($user['role'] === 'tamu') {
                header("Location: /touringfund/user/dashboard.php");
            } else {
                header("Location: /touringfund/pages/dashboard.php");
            }
            exit;
        } else {
            $errors[] = "Email atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - TouringFund</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --primary: #0f9d58;
            --primary-hover: #0c7c43;
            --background: #f9fafa;
            --card: #ffffff;
            --text: #333;
            --muted: #777;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 16px;
        }

        .login-card {
            background: var(--card);
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.05);
            width: 100%;
            max-width: 380px;
            transition: all .3s ease;
        }
        .login-card:hover {
            box-shadow: 0 12px 32px rgba(0,0,0,.08);
        }

        .login-card h2 {
            margin-bottom: 24px;
            text-align: center;
            color: var(--text);
            font-size: 24px;
            font-weight: 600;
        }

        .login-card label {
            font-weight: 500;
            margin-top: 12px;
            display: block;
            color: var(--muted);
            font-size: 14px;
        }

        .login-card input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: border .2s;
        }
        .login-card input:focus {
            border-color: var(--primary);
        }

        .login-card button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background .3s, transform .2s;
        }
        .login-card button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .alert {
            background: #fff3f3;
            padding: 10px;
            border: 1px solid #f8caca;
            border-radius: 10px;
            margin-bottom: 12px;
            color: #c00;
            font-size: 13px;
        }

        .register-link {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
            color: var(--muted);
        }
        .register-link a {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login</h2>
        <?php if(!empty($_SESSION['flash'])): ?>
            <div class="alert"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
        <?php endif; ?>
        <?php if($errors): foreach($errors as $e): ?>
            <div class="alert"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; endif; ?>

        <form method="post">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
    </div>
</body>
</html>
