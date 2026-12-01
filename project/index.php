<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: /profile/');
    exit;
}

include __DIR__ . '/include/header.php';
?>
<section>
    <div class="container py-3">
        <?php if (isset($_GET['error']) && is_string($_GET['error'])): ?>
            <div class="border border-danger text-danger text-center p-3 my-3 mx-auto w-50">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <h3 class="text-center display-3">Вход</h3>
        <form action="/admin/controllers/login.php" method="post" class="w-50 m-auto">
            <div class="mb-3">
                <label for="login" class="form-label fs-5">Ваш логин</label>
                <input type="text" class="form-control shadow-sm px-3 rounded-pill fs-3"
                       id="login" name="login" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fs-5">Ваш пароль</label>
                <input type="password" class="form-control shadow-sm px-3 rounded-pill fs-3"
                       id="password" name="password" required>
            </div>
            <input type="submit" class="btn btn-success my-3 w-100 shadow-sm p-3 fs-3 rounded-pill fw-bold"
                   value="Войти">
        </form>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
