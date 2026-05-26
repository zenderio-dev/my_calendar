<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка задачи</title>
</head>
<body>

<h1>Карточка задачи</h1>

<p>
    <a href="index.php">Вернуться к календарю</a>
</p>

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

<form method="post" action="index.php?action=update&id=<?= htmlspecialchars($_GET['id']) ?>">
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

    <p>
        <label><input type="checkbox" name="is_done" value="1" <?= $task->is_done ? "checked" : "" ?>> Задача выполнена</label>
    </p>

    <button type="submit">Сохранить изменения</button>
</form>

</body>
</html>