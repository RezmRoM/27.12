<?php
session_start();
require_once 'db.php';

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query(SQL_MAIN_LIST);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= PAGE_MAIN_TITLE ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar">
                <a class="logo-md" href="#"><?= SITE_TITLE ?></a>
                <ul class="nav-btn-container">
                    <li><a class="btn btn-primary-outline" href="index.php?action=logout">Выход</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="hero-section">
                <h1 class="hero-heading"><?= PAGE_MAIN_TITLE ?></h1>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?= LBL_FIELD_1 ?></th>
                            <th><?= LBL_FIELD_2 ?></th>
                            <th><?= LBL_FIELD_3 ?></th>
                            <th><?= LBL_DICT ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $v1 = $row[KEY_F1];
                                $v2 = $row[KEY_F2];
                                $v3 = $row[KEY_F3];
                                $v4 = $row[KEY_F4_ALIAS];

                                echo "<tr>";
                                echo "<td>$v1</td>";
                                echo "<td>$v2</td>";
                                echo "<td>$v3</td>";
                                echo "<td>$v4</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;'>Нет данных</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>