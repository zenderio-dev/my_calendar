<?php

class Task {
    public string $title;
    public string $type;
    public string $place;
    public string $start_at;
    public int $duration_minutes;
    public string $comment;
    public int $is_done;

    public array $errors = [];

    public static array $types = [
        "Встреча",
        "Звонок",
        "Совещание",
        "Дело"
    ];

    public static array $durations = [
        30 => "30 минут",
        60 => "1 час",
        90 => "1 час 30 минут",
        120 => "2 часа",
        180 => "3 часа",
    ];

    public function __construct(array $data = []){
        $this->title = trim($data["title"] ?? "");
        $this->type = $data["type"] ?? "Встреча";
        $this->place = trim($data["place"] ?? "");
        $this->start_at = str_replace("T", " ", $data["start_at"] ?? "");
        $this->duration_minutes = (int)($data["duration_minutes"] ?? 60);
        $this->comment = trim($data["comment"] ?? "");
        $this->is_done = !empty($data["is_done"]) ? 1 : 0;

    }

    public function validate(): bool {
        $this->errors = [];

        if ($this->title === "") {
            $this->errors[] = "Введите название задачи";
        }

        if (!in_array($this->type, self::$types, true)) {
            $this->errors[] = "Выберите конкретный тип задачи.";
        }

        if ($this->place === "") {
            $this->errors[] = "Введите место.";
        }

        if ($this->start_at === "") {
            $this->errors[] = "Введите дату и время.";
        }

        if (!array_key_exists($this->duration_minutes, self::$durations)) {
            $this->errors[] = "Выберите длительность.";
        }

        return empty($this->errors);
    }

    public function save(mysqli $db): void {
        $sql = "
            INSERT INTO tasks
            (title, type, place, start_at, duration_minutes, comment, is_done, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ";
        $stmt = mysqli_prepare($db, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssisi",
            $this->title,
            $this->type,
            $this->place,
            $this->start_at,
            $this->duration_minutes,
            $this->comment,
            $this->is_done
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    public function update(mysqli $db, int $id): void {
        $sql = "
            UPDATE tasks
            SET title = ?, 
                type = ?, 
                place = ?, 
                start_at = ?, 
                duration_minutes = ?, 
                comment = ?, 
                is_done = ?, 
                updated_at = NOW()
            WHERE id = ?
        ";
        $stmt = mysqli_prepare($db, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssisii",
            $this->title,
            $this->type,
            $this->place,
            $this->start_at,
            $this->duration_minutes,
            $this->comment,
            $this->is_done,
            $id
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    public static function find(mysqli $db, int $id): ?array {
        $sql = "SELECT * FROM tasks WHERE id = ? AND deleted_at IS NULL";

        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $task = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $task ?: null;
    }

    public static function readAll(mysqli $db, string $filter = 'current', string $date = ''): array {
        if ($filter === 'overdue') {
            $sql = "
                SELECT * FROM tasks 
                WHERE deleted_at IS NULL
                AND is_done = FALSE
                AND start_at < NOW()
                ORDER BY start_at ASC
            ";
            $result = mysqli_query($db, $sql);
        } elseif ($filter == 'done') {
            $sql = "
                SELECT * FROM tasks
                WHERE deleted_at IS NULL
                AND is_done = TRUE
                ORDER BY start_at DESC
            ";
            $result = mysqli_query($db, $sql);
        } elseif ($filter == 'date' && $date !== '') {
            $sql = "
                SELECT * FROM tasks
                WHERE deleted_at IS NULL
                AND DATE(start_at) = ?
                ORDER BY start_at ASC
            ";

            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param($stmt, "s", $date);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        } else {
            $sql = "
                SELECT * FROM tasks
                WHERE deleted_at IS NULL
                AND is_done = FALSE
                AND start_at >= NOW()
                ORDER BY start_at ASC
            ";
            $result = mysqli_query($db, $sql);
        }

        $tasks = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $tasks[] = $row;
        }

        return $tasks;
    }
}
