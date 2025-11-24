<?php
// login.php
require_once 'koneksi.php';
require_once 'helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, fullname FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'] ?? $username;
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>

    <!-- ====== SOFT PINK MODERN THEME CSS ====== -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #f8d7e3, #f3c2d5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #6b4556;
        }

        .container {
            background: #ffffff;
            width: 360px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(255, 150, 180, 0.4);
            text-align: center;
            animation: fadeDown 0.6s ease-out;
            border: 2px solid #f6ccda;
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            margin: 0 0 15px 0;
            color: #d96b9a;
            letter-spacing: 1px;
            font-size: 28px;
            font-weight: 600;
        }

        .error {
            background: #ffb8c6;
            padding: 10px;
            border-radius: 6px;
            color: #7a3b4a;
            margin-bottom: 15px;
            font-size: 14px;
            border: 1px solid #ff9bb2;
        }

        label {
            float: left;
            font-size: 14px;
            margin-bottom: 5px;
            color: #b3698b;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            background: #ffe7ef;
            border: 1px solid #f3b6ca;
            color: #7b4b5e;
            font-size: 14px;
            margin-bottom: 15px;
            outline: none;
            transition: 0.25s;
        }

        input:focus {
            border-color: #e48fb1;
            background: #ffedf3;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #e57aae;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.25s;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        button:hover {
            background: #f191bf;
        }
    </style>
    <!-- =========================================== -->

</head>

<body>

    <div class="container">
        <h2>Login</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>

</body>

</html>