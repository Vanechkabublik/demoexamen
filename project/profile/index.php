<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: /');
    exit;
}

include __DIR__ . '/../function/function.php';
include __DIR__ . '/../include/header.php';
?>
<section>
    <div class="container py-3">
        <h3 class="display-3 text-center">Личный кабинет</h3>
        <?= fnOutCardProfile($_SESSION['login']) ?>
        <a href="/application/" class="btn btn-success my-3 w-100 shadow-sm p-3 fs-3 rounded-pill fw-bold">
            Сформировать заявку
        </a>
    </div>
</section>
<?php include __DIR__ . '/../include/footer.php'; ?>
