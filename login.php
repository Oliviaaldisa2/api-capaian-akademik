<?php
session_start();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $inputCaptcha = trim($_POST['captcha'] ?? '');
    $sessionCaptcha = $_SESSION['captcha_code'] ?? '';

    if ($sessionCaptcha === '' || strcasecmp($inputCaptcha, $sessionCaptcha) !== 0) {
        $error = "Kode reCAPTCHA salah, silakan coba lagi.";
    } elseif ($username === '' || $password === '') {
        $error = "Username/NPM dan password wajib diisi.";
    } else {
        $success = "Captcha benar! Login untuk " . htmlspecialchars($username) . " siap diproses.";
    }
}

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$captchaCode = substr(str_shuffle($chars), 0, 5);
$_SESSION['captcha_code'] = $captchaCode;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Capaian Akademik</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 14px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .captcha-box {
            background: #e2e8f0;
            padding: 8px 12px;
            border-radius: 5px;
            letter-spacing: 4px;
            font-weight: bold;
            font-size: 18px;
            display: inline-block;
            margin-bottom: 8px;
            user-select: none;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #0f2942;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .msg-error {
            color: #b91c1c;
            background: #fee2e2;
            padding: 8px 10px;
            border-radius: 5px;
            margin-bottom: 12px;
            font-size: 13px;
        }
        .msg-success {
            color: #15803d;
            background: #dcfce7;
            padding: 8px 10px;
            border-radius: 5px;
            margin-bottom: 12px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h3>Login Sistem</h3>

        <?php if ($error !== ""): ?>
            <div class="msg-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success !== ""): ?>
            <div class="msg-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">NPM / Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="captcha">Kode reCAPTCHA</label>
                <div class="captcha-box"><?= htmlspecialchars($captchaCode) ?></div>
                <input type="text" id="captcha" name="captcha" placeholder="Ketik kode di atas" required>
            </div>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>