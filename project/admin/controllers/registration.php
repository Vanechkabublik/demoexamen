<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: /profile/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /register/');
    exit;
}

$name = trim(filter_input(INPUT_POST, 'name') ?: '');
$surname = trim(filter_input(INPUT_POST, 'surname') ?: '');
$patronymic = trim(filter_input(INPUT_POST, 'patronymic') ?: '');
$login = filter_input(INPUT_POST, 'login') ?: '';
$phone = filter_input(INPUT_POST, 'phone') ?: '';
$email = filter_input(INPUT_POST, 'email') ?: '';
$password = filter_input(INPUT_POST, 'password') ?: '';
$namePattern = '/\A[а-яА-ЯЁё ]{2,40}\z/u';

if (!preg_match($namePattern, $name) || !preg_match($namePattern, $surname)
    || !preg_match($namePattern, $patronymic) || !preg_match('/\A[A-Za-z0-9]{2,40}\z/', $login)
    || !preg_match('/\A\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $phone)
    || strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/\A.{6,50}\z/us', $password)) {
    header('Location: /register/?error=' . rawurlencode('Проверьте введенные данные'));
    exit;
}

include __DIR__ . '/../../function/connect.php';

$query = $connect->prepare('SELECT id_user FROM `user` WHERE login = ?');
$query->bind_param('s', $login);
$query->execute();
$duplicateError = 'Пользователь с таким логином уже зарегистрирован';

if ($query->get_result()->num_rows) {
    header('Location: /register/?error=' . rawurlencode($duplicateError));
    exit;
}

$role = $connect->query("SELECT id_role FROM `role` WHERE name = 'user'")->fetch_assoc()['id_role'];
$sql = 'INSERT INTO `user` (name, surname, patronymic, login, phone, email, password, id_role)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
$query = $connect->prepare($sql);
$query->bind_param('sssssssi', $name, $surname, $patronymic, $login, $phone, $email, $password, $role);

try {
    $query->execute();
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() !== 1062) {
        throw $exception;
    }

    header('Location: /register/?error=' . rawurlencode($duplicateError));
    exit;
}

session_regenerate_id(true);
$_SESSION['login'] = $login;
$_SESSION['role'] = 'user';
header('Location: /profile/');
exit;
