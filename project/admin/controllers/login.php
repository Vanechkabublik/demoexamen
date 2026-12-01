<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$login = filter_input(INPUT_POST, 'login') ?: '';
$password = filter_input(INPUT_POST, 'password') ?: '';

include __DIR__ . '/../../function/connect.php';

$sql = 'SELECT u.login, r.name AS role
        FROM `user` AS u
        INNER JOIN `role` AS r ON r.id_role = u.id_role
        WHERE u.login = ? AND BINARY u.password = ?';
$query = $connect->prepare($sql);
$query->bind_param('ss', $login, $password);
$query->execute();
$user = $query->get_result()->fetch_assoc();

if (!$user) {
    header('Location: /?error=' . rawurlencode('Неверный логин или пароль'));
    exit;
}

session_regenerate_id(true);
$_SESSION['login'] = $user['login'];
$_SESSION['role'] = $user['role'];

header('Location: ' . ($_SESSION['role'] === 'admin' ? '/admin/' : '/profile/'));
exit;
