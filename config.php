<?php
// === БАЗА ДАННЫХ ===
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'Poliklinika');

// === ЗАГОЛОВКИ САЙТА ===
define('SITE_TITLE', 'Поликлиника №1');
define('PAGE_LOGIN_TITLE', 'Вход в систему');
define('PAGE_REG_TITLE', 'Регистрация пациента');
define('PAGE_MAIN_TITLE', 'Список пациентов');

// === ЛЕЙБЛЫ ===
define('LBL_LOGIN', 'Логин');
define('LBL_PASS', 'Пароль');
define('LBL_FIELD_1', 'Фамилия');
define('LBL_FIELD_2', 'Имя');
define('LBL_FIELD_3', 'Дата рождения');
define('LBL_DICT', 'Пол');

// === КЛЮЧИ (из БД) ===
define('KEY_USER_ID', 'uchetniye_zapisi_id'); 
define('KEY_DICT_ID', 'pol_id');
define('KEY_DICT_VAL', 'nazvaniye');

define('KEY_F1', 'familiya');
define('KEY_F2', 'imya');
define('KEY_F3', 'data_rozhdeniya');
define('KEY_F4_ALIAS', 'dict_val');

// === SQL ===

// 1. Вход
define('SQL_LOGIN', "SELECT * FROM UchetniyeZapisi WHERE login='%s' AND parol='%s'");

// 2. Справочник
define('SQL_DICT', "SELECT * FROM Pol");

// 3. Главная (JOIN)
define('SQL_MAIN_LIST', "
    SELECT Pacienty.familiya, Pacienty.imya, Pacienty.data_rozhdeniya, Pol.nazvaniye as dict_val 
    FROM Pacienty 
    JOIN Pol ON Pacienty.id_pol = Pol.pol_id
");

// 4. Создание юзера
define('SQL_INSERT_USER', "INSERT INTO UchetniyeZapisi (login, parol) VALUES ('%s', '%s')");

// 5. Создание пациента
define('SQL_INSERT_DATA', "INSERT INTO Pacienty 
    (familiya, imya, data_rozhdeniya, id_pol, id_uchetniye_zapisi) 
    VALUES ('%s', '%s', '%s', '%s', '%d')");
?>