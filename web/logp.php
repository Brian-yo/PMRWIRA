<?php
session_start();
 __DIR__ . '/../koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login statis untuk admin
    if ($username === 'prasmakenpas' && $password === 'palangm344') {
        $_SESSION['login'] = true;
        header("Location: ../Form/admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | PMR SMKN Pasirian</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --pmi-red: #E11A27; --bg: #F8F9FA; }
        body { margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; background: var(--bg); font-family: 'Inter', sans-serif; }
        .login-box { width: 100%; max-width: 360px; padding: 40px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; }
        .logo { height: 50px; margin-bottom: 20px; }
        h2 { margin: 0; font-size: 20px; font-weight: 800; }
        p { color: #888; font-size: 13px; margin: 5px 0 25px; }
        .form-group { text-align: left; margin-bottom: 15px; }
        label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; color: #666; }
        input { width: 100%; padding: 12px; border: 1.5px solid #EEE; border-radius: 10px; font-size: 14px; }
        input:focus { outline: none; border-color: var(--pmi-red); }
        .btn { width: 100%; padding: 12px; background: var(--pmi-red); color: #fff; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(225,26,39,0.3); }
        .err { color: var(--pmi-red); font-size: 12px; margin-bottom: 15px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d2/Palang_Merah_Indonesia.svg/1200px-Palang_Merah_Indonesia.svg.png" class="logo">
        <h2>Admin Panel</h2>
        <p>PMR Unit Wira 01 SMKN Pasirian</p>

        <?php if(isset($error)) echo "<div class='err'>$error</div>"; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn">Masuk Sistem</button>
        </form>
    </div>
</body>
</html>