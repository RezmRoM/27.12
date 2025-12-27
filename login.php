<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $parol = $_POST['parol'];

    $sql = sprintf(SQL_LOGIN, $conn->real_escape_string($login), $conn->real_escape_string($parol));
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row[KEY_USER_ID];
        header("Location: index.php");
    } else {
        $error = "Ошибка входа";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= PAGE_LOGIN_TITLE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar">
                <a class="logo-md" href="#"><?= SITE_TITLE ?></a>
                <ul class="nav-btn-container">
                    <li><a class="btn btn-primary" href="register.php">Регистрация</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="form-section">
                <h2 class="form-heading"><?= PAGE_LOGIN_TITLE ?></h2>
                <?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>
                
                <form action="" method="POST">
                    <div class="form-group">
                        <label><?= LBL_LOGIN ?></label>
                        <input type="text" name="login" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label><?= LBL_PASS ?></label>
                        <input type="password" name="parol" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>