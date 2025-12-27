<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $f1 = $_POST['f1'];
    $f2 = $_POST['f2'];
    $f3 = $_POST['f3'];
    $dict_id = $_POST['dict_id'];
    $login = $_POST['login'];
    $pass = $_POST['parol'];

    // 1. Юзер
    $sql_uchet = sprintf(SQL_INSERT_USER, $login, $pass);
    
    if ($conn->query($sql_uchet) === TRUE) {
        $last_id = $conn->insert_id;

        // 2. Данные
        $sql_data = sprintf(SQL_INSERT_DATA, $f1, $f2, $f3, $dict_id, $last_id);
        
        if ($conn->query($sql_data) === TRUE) {
            header("Location: login.php");
        } else { echo "Error: " . $conn->error; }
    } else { echo "Error: " . $conn->error; }
}

$result_dict = $conn->query(SQL_DICT);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= PAGE_REG_TITLE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar">
                <a class="logo-md" href="#"><?= SITE_TITLE ?></a>
                <ul class="nav-btn-container">
                    <li><a class="btn btn-primary-outline" href="login.php">Вход</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="form-section">
                <h2 class="form-heading"><?= PAGE_REG_TITLE ?></h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label><?= LBL_FIELD_1 ?></label>
                        <input type="text" name="f1" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label><?= LBL_FIELD_2 ?></label>
                        <input type="text" name="f2" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label><?= LBL_FIELD_3 ?></label>
                        <input type="date" name="f3" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label><?= LBL_DICT ?></label>
                        <select name="dict_id" class="form-control" required>
                            <?php
                            if ($result_dict->num_rows > 0) {
                                while($row = $result_dict->fetch_assoc()) {
                                    $id = $row[KEY_DICT_ID];
                                    $val = $row[KEY_DICT_VAL];
                                    
                                    echo "<option value='$id'>$val</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <div class="form-group">
                        <label><?= LBL_LOGIN ?></label>
                        <input type="text" name="login" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label><?= LBL_PASS ?></label>
                        <input type="password" name="parol" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Зарегистрироваться</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>