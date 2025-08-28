<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'tamu';

    if (!$name || !$email || !$password) $errors[] = "Semua field wajib diisi.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $ins->execute([$name,$email,$hash,$role]);
            $_SESSION['flash'] = "Registrasi sukses. Silakan login.";
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - TouringFund</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary), #088);
        }
        .register-card {
            background: var(--card);
            padding: 32px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
            width: 100%;
            max-width: 400px;
        }
        .register-card h2 {
            margin-bottom: 16px;
            text-align: center;
            color: var(--primary);
        }
        .register-card label {
            font-weight: bold;
            margin-top: 8px;
            display: block;
        }
        .register-card input {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .register-card button {
            width: 100%;
            padding: 10px;
            margin-top: 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background .3s;
        }
        .register-card button:hover {
            background: #099b66;
        }
        .alert {
            background: #ffecec;
            padding: 8px;
            border: 1px solid #f5c2c2;
            border-radius: 4px;
            margin-bottom: 8px;
            color: #b10000;
            font-size: 14px;
        }
        .login-link {
            margin-top: 12px;
            text-align: center;
            font-size: 14px;
        }
        .login-link a {
            color: var(--primary);
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <h2>Register</h2>
        <?php if($errors): foreach($errors as $e): ?>
            <div class="alert"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; endif; ?>

        <form method="post">
            <label>Nama</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Daftar</button>
        </form>
        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
