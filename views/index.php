<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой календарь</title>
</head>
<body>

<h1>Мой календарь</h1>

<fieldset>
    <legend style="font-weight: bold;">Новая задача</legend>

    <?php if ($successMessage): ?>
        <p style="color: green;"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <p>Исправьте ошибки:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?action=store">
        <p>
            <label>Тема:</label><br>
            <input type="text" name="title" value="<?= htmlspecialchars($task->title) ?>">
        </p>

        <p>
            <label>Тип:</label><br>
            <select name="type">
                <?php foreach (Task::$types as $type): ?>
                    <option value="<?= htmlspecialchars($type) ?>" <?= $task->type === $type ? "selected" : "" ?>>
                        <?= htmlspecialchars($type) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Место:</label><br>
            <input type="text" name="place" value="<?= htmlspecialchars($task->place) ?>">
        </p>

        <p>
            <label>Дата и время:</label><br>
            <input type="datetime-local" name="start_at" value="<?= htmlspecialchars(str_replace(" ", "T", $task->start_at)) ?>">
        </p>

        <p>
            <label>Длительность:</label><br>
            <select name="duration_minutes">
                <?php foreach (Task::$durations as $minutes => $duration): ?>
                    <option value="<?= $minutes ?>" <?= $task->duration_minutes === $minutes ? "selected" : "" ?>>
                        <?= htmlspecialchars($duration) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Комментарий:</label><br>
            <textarea name="comment" rows="5" cols="50"><?= htmlspecialchars($task->comment) ?></textarea>
        </p>

        <button type="submit">Добавить</button>
    </form>
</fieldset>

<br>

<fieldset>
    <legend>список задач</legend>

    <p>
        <a href="index.php?filter=current">Текущие задачи</a> |
        <a href="index.php?filter=overdue">Просроченные задачи</a> |
        <a href="index.php?filter=done">Выполненные задачи</a>
    </p>

    <form method="get" action="index.php">
        <input type="hidden" name="filter" value="date">
        <label>Задачи на дату:</label>
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
        <button type="submit">Показать</button>
    </form>

    <br>

    <?php if (empty($tasks)): ?>
        <p>Задач нет.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Тип</th>
                <th>Задача</th>
                <th>Место</th>
                <th>Дата и время</th>
                <th>Длительность</th>
                <th>Статус</th>
            </tr>

            <?php foreach ($tasks as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item["type"]) ?></td>
                    <td><a href="index.php?action=show&id=<?= htmlspecialchars($item["id"]) ?>"><?= htmlspecialchars($item["title"]) ?></a></td>
                    <td><?= htmlspecialchars($item["place"]) ?></td>
                    <td><?= htmlspecialchars($item["start_at"]) ?></td>
                    <td><?= htmlspecialchars(Task::$durations[$item["duration_minutes"]] ?? $item["duration_minutes"] . " минут") ?></td>
                    <td><?= $item["is_done"] ? "Выполнена" : "Не выполнена" ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</fieldset>

</body>
</html>
