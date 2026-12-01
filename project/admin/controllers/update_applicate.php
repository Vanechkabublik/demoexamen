<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: /');
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: /profile/');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$type = filter_input(INPUT_GET, 'type');
$info = $type === 'canceled' ? trim(filter_input(INPUT_GET, 'info') ?? '') : null;

if ($id < 1 || !in_array($type, ['process', 'confirmed', 'canceled'], true)) {
    header('Location: /admin/');
    exit;
}

if ($type === 'canceled' && $info === '') {
    header('Location: /admin/?error=' . rawurlencode('Укажите причину отмены'));
    exit;
}

include __DIR__ . '/../../function/connect.php';

$query = $connect->prepare('SELECT id_status FROM `status` WHERE code = ?');
$query->bind_param('s', $type);
$query->execute();
$status = $query->get_result()->fetch_assoc()['id_status'];

$sql = "UPDATE `application` AS a
        INNER JOIN `status` AS s ON s.id_status = a.id_status
        SET a.id_status = ?, a.status_info = ?
        WHERE a.id_application = ?
          AND (s.code = 'new' OR (s.code = 'process' AND ? <> 'process'))";
$query = $connect->prepare($sql);
$query->bind_param('isis', $status, $info, $id, $type);
$query->execute();

header('Location: /admin/');
exit;
