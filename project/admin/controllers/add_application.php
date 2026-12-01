<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: /');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /application/');
    exit;
}

$address = trim(filter_input(INPUT_POST, 'address') ?? '');
$phone = filter_input(INPUT_POST, 'phone') ?: '';
$date = filter_input(INPUT_POST, 'date') ?: '';
$time = filter_input(INPUT_POST, 'time') ?: '';
$pay = filter_input(INPUT_POST, 'pay', FILTER_VALIDATE_INT);
$otherService = filter_input(INPUT_POST, 'service') === '1';
$service = $otherService ? 1 : filter_input(INPUT_POST, 'category', FILTER_VALIDATE_INT);
$description = $otherService ? trim(filter_input(INPUT_POST, 'description') ?? '') : '';
$error = 'Location: /application/?error=' . rawurlencode('Проверьте введенные данные');

if (!preg_match('/\A.{1,200}\z/u', $address)
    || !preg_match('/\A\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $phone)
    || !preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $date, $dateParts)
    || !checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1])
    || !preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $time)
    || $pay < 1 || ($otherService ? $description === '' : $service <= 1)) {
    header($error);
    exit;
}

include __DIR__ . '/../../function/connect.php';

$query = $connect->prepare('SELECT id_user FROM `user` WHERE login = ?');
$query->bind_param('s', $_SESSION['login']);
$query->execute();
$user = $query->get_result()->fetch_assoc();

if (!$user) {
    session_unset();
    header('Location: /');
    exit;
}

$status = $connect->query("SELECT id_status FROM `status` WHERE code = 'new'")->fetch_assoc()['id_status'];
$sql = 'INSERT INTO `application` (id_user, id_pay, id_service, id_status, description, `date`, `time`, phone, address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
$query = $connect->prepare($sql);
$query->bind_param('iiiisssss', $user['id_user'], $pay, $service, $status, $description, $date, $time, $phone, $address);

try {
    $query->execute();
} catch (mysqli_sql_exception $exception) {
    if (!in_array($exception->getCode(), [1406, 1452], true)) {
        throw $exception;
    }

    header($error);
    exit;
}

header('Location: /profile/');
exit;
