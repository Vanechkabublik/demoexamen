<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: /profile/');
    exit;
}

include __DIR__ . '/../include/header.php';
?>
<section>
    <div class="container py-3">
        <h3 class="display-3 text-center">Регистрация</h3>
        <?php if (isset($_GET['error']) && is_string($_GET['error'])): ?>
            <div class="w-50 mx-auto text-danger border border-danger p-3 my-3">
                <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <form action="/admin/controllers/registration.php" method="post" class="w-50 mx-auto needs-validation" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label fs-3">Имя</label>
                <input type="text" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="name" name="name" pattern="[а-яА-ЯЁё ]{2,40}" required aria-describedby="nameHelp">
                <div id="nameHelp" class="form-text fs-6">Кириллица и пробелы, от 2 до 40 символов</div>
                <div class="invalid-feedback fs-4">Проверьте введенные данные</div>
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label fs-3">Фамилия</label>
                <input type="text" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="surname" name="surname" pattern="[а-яА-ЯЁё ]{2,40}" required aria-describedby="surnameHelp">
                <div id="surnameHelp" class="form-text fs-6">Кириллица и пробелы, от 2 до 40 символов</div>
                <div class="invalid-feedback fs-4">Проверьте введенные данные</div>
            </div>
            <div class="mb-3">
                <label for="patronymic" class="form-label fs-3">Отчество</label>
                <input type="text" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="patronymic" name="patronymic" pattern="[а-яА-ЯЁё ]{2,40}" required aria-describedby="patronymicHelp">
                <div id="patronymicHelp" class="form-text fs-6">Кириллица и пробелы, от 2 до 40 символов</div>
                <div class="invalid-feedback fs-4">Проверьте введенные данные</div>
            </div>
            <div class="mb-3">
                <label for="login" class="form-label fs-3">Логин</label>
                <input type="text" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="login" name="login" pattern="[A-Za-z0-9]{2,40}" required aria-describedby="loginHelp">
                <div id="loginHelp" class="form-text fs-6">Латинские буквы и цифры, от 2 до 40 символов</div>
                <div class="invalid-feedback fs-4">Проверьте введенные данные</div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label fs-3">Телефон</label>
                <input type="tel" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="phone" name="phone" pattern="\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}"
                       placeholder="+7(XXX)-XXX-XX-XX" minlength="17" maxlength="17" required>
                <div class="invalid-feedback fs-4">Введите телефон в формате +7(XXX)-XXX-XX-XX</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fs-3">Email</label>
                <input type="email" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="email" name="email" maxlength="50" required>
                <div class="invalid-feedback fs-4">Введите адрес электронной почты</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fs-3">Пароль</label>
                <input type="password" class="form-control fs-3 rounded-pill shadow-sm px-3"
                       id="password" name="password" minlength="6" maxlength="50" required>
                <div class="invalid-feedback fs-4">Введите пароль длиной не менее 6 символов</div>
            </div>
            <button type="submit" class="btn btn-success p-3 rounded-pill shadow-sm fw-bold w-100 fs-3 my-3">
                Зарегистрироваться
            </button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../include/footer.php'; ?>
