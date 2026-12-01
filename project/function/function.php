<?php
include __DIR__ . '/connect.php';

function fnOutService()
{
    global $connect;

    $result = $connect->query('SELECT id_service, name FROM `service` WHERE id_service > 1 ORDER BY id_service');
    $data = '';

    foreach ($result as $item) {
        $data .= sprintf(
            '<option value="%d">%s</option>',
            $item['id_service'],
            htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8')
        );
    }

    return $data;
}

function fnOutPay()
{
    global $connect;

    $result = $connect->query('SELECT id_pay, name FROM `pay` ORDER BY id_pay');
    $data = '';

    foreach ($result as $item) {
        $data .= sprintf(
            '<option value="%d">%s</option>',
            $item['id_pay'],
            htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8')
        );
    }

    return $data;
}

function fnOutCardProfile($login)
{
    global $connect;

    $sql = 'SELECT a.id_application, st.status, a.status_info, a.date, a.time,
                   p.name AS pname, se.name AS sname, st.code, a.description, se.id_service
            FROM `application` AS a
            INNER JOIN `service` AS se ON se.id_service = a.id_service
            INNER JOIN `pay` AS p ON p.id_pay = a.id_pay
            INNER JOIN `status` AS st ON st.id_status = a.id_status
            INNER JOIN `user` AS u ON u.id_user = a.id_user
            WHERE u.login = ?
            ORDER BY a.id_application DESC';
    $query = $connect->prepare($sql);
    $query->bind_param('s', $login);
    $query->execute();
    $result = $query->get_result();

    if (!$result->num_rows) {
        return '<h4 class="display-6 text-center">Заявок не найдено</h4>';
    }

    $data = '<div class="cards my-4 row row-cols-1 row-cols-md-3 g-4">';

    foreach ($result as $item) {
        $item = array_map(static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'), $item);
        $color = match ($item['code']) {
            'canceled' => 'text-body-tertiary',
            'confirmed' => 'text-success',
            'process' => 'text-info-emphasis',
            default => '',
        };
        $reason = $item['code'] === 'canceled'
            ? '<p class="card-text mb-2"><span class="fw-semibold">Причина отмены</span>: ' . $item['status_info'] . '</p>'
            : '';

        $data .= sprintf(
            '<div class="col">
                <div class="card mb-3 %s">
                    <div class="card-body text-break">
                        <h5 class="card-title fs-3">Заявка №%d</h5>
                        <p class="card-text mb-2"><span class="fw-semibold">Статус заявки</span>: %s</p>
                        %s
                        <p class="card-text mb-2"><span class="fw-semibold">Категория</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Дата</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Время</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Способ оплаты</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Описание</span>: %s</p>
                    </div>
                </div>
            </div>',
            $color,
            $item['id_application'],
            $item['status'],
            $reason,
            $item['sname'],
            $item['date'],
            $item['time'],
            $item['pname'],
            (int) $item['id_service'] === 1 ? $item['description'] : $item['sname']
        );
    }

    return $data . '</div>';
}

function fnOutCardAdmin($code = null)
{
    global $connect;

    $sql = 'SELECT a.id_application, u.name AS u_name, u.surname, u.patronymic,
                   st.status, a.status_info, a.date, a.time, a.address, p.name AS pname,
                   se.name AS sname, st.code, a.description, se.id_service, a.phone AS a_phone
            FROM `application` AS a
            INNER JOIN `service` AS se ON se.id_service = a.id_service
            INNER JOIN `pay` AS p ON p.id_pay = a.id_pay
            INNER JOIN `status` AS st ON st.id_status = a.id_status
            INNER JOIN `user` AS u ON u.id_user = a.id_user';

    if ($code === null) {
        $result = $connect->query($sql . ' ORDER BY a.id_application DESC');
    } else {
        $query = $connect->prepare($sql . ' WHERE st.code = ? ORDER BY a.id_application DESC');
        $query->bind_param('s', $code);
        $query->execute();
        $result = $query->get_result();
    }

    if (!$result->num_rows) {
        $message = match ($code) {
            'new' => 'Новых заявок не найдено',
            'process' => 'Заявок в процессе не найдено',
            'canceled' => 'Отмененных заявок не найдено',
            'confirmed' => 'Выполненных заявок не найдено',
            default => 'Заявок не найдено',
        };

        return '<h4 class="display-6 text-center">' . $message . '</h4>';
    }

    $data = '<div class="cards row row-cols-1 row-cols-lg-2 row-cols-xl-3 g-4">';

    foreach ($result as $item) {
        $item = array_map(static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'), $item);
        $id = (int) $item['id_application'];
        $color = match ($item['code']) {
            'canceled' => 'text-body-tertiary',
            'confirmed' => 'text-success',
            'process' => 'text-info-emphasis',
            default => '',
        };
        $reason = $item['code'] === 'canceled'
            ? '<p class="card-text mb-2"><span class="fw-semibold">Причина отказа</span>: ' . $item['status_info'] . '</p>'
            : '';
        $buttons = '';

        if ($item['code'] === 'new' || $item['code'] === 'process') {
            $buttons = '<div class="buttons d-flex justify-content-between flex-wrap">';

            if ($item['code'] === 'new') {
                $buttons .= sprintf(
                    '<a href="/admin/controllers/update_applicate.php?id=%d&amp;type=process"
                        class="btn btn-outline-warning p-2 w-100 rounded-3 shadow-sm fw-bold fs-6 my-2">В работе</a>',
                    $id
                );
            }

            $buttons .= sprintf(
                '<a href="/admin/controllers/update_applicate.php?id=%d&amp;type=confirmed"
                    class="btn btn-outline-success p-2 w-100 rounded-3 shadow-sm fw-bold fs-6 my-2">Выполнено</a>
                <form action="/admin/controllers/update_applicate.php" method="get" class="w-100">
                    <input type="hidden" name="id" value="%d">
                    <input type="hidden" name="type" value="canceled">
                    <textarea class="form-control fs-3 rounded-5 shadow-sm" rows="6" name="info"
                              required placeholder="Причина отмены" aria-label="Причина отмены"></textarea>
                    <button class="btn btn-outline-danger p-2 w-100 rounded-3 shadow-sm fw-bold fs-6 my-2">
                        Отменить
                    </button>
                </form>
            </div>',
                $id,
                $id
            );
        }

        $data .= sprintf(
            '<div class="col">
                <div class="card mb-3 %s">
                    <div class="card-body text-break">
                        <h5 class="card-title fs-3">Заявка №%d</h5>
                        <p class="card-text mb-2"><span class="fw-semibold">Фамилия</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Имя</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Отчество</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Адрес</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Телефон</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Статус заявки</span>: %s</p>
                        %s
                        <p class="card-text mb-2"><span class="fw-semibold">Категория</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Дата</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Время</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Способ оплаты</span>: %s</p>
                        <p class="card-text mb-2"><span class="fw-semibold">Описание</span>: %s</p>
                        %s
                    </div>
                </div>
            </div>',
            $color,
            $id,
            $item['surname'],
            $item['u_name'],
            $item['patronymic'],
            $item['address'],
            $item['a_phone'],
            $item['status'],
            $reason,
            $item['sname'],
            $item['date'],
            $item['time'],
            $item['pname'],
            (int) $item['id_service'] === 1 ? $item['description'] : $item['sname'],
            $buttons
        );
    }

    return $data . '</div>';
}

function fnOutCardAdminStatus($code)
{
    return fnOutCardAdmin($code);
}
