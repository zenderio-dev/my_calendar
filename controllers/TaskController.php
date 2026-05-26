<?php

class TaskController {
    private mysqli $db;

    public function __construct(mysqli $db) {
        $this->db = $db;
    }

    public function index(): void {
        $successMessage = $_SESSION["success"] ?? "";
        $errors = $_SESSION["errors"] ?? [];
        $oldData = $_SESSION["old"] ?? [];

        unset($_SESSION["success"], $_SESSION["errors"], $_SESSION["old"]);

        $task = new Task($oldData);

        $filter = $_GET["filter"] ?? "current";
        $date = $_GET["date"] ?? "";

        $tasks = Task::readAll($this->db, $filter, $date);

        require "views/index.php";
    }

    public function store(): void {
        $task = new Task($_POST);

        if ($task->validate()) {
            $task->save($this->db);

            $_SESSION["success"] = "Задача успешно добавлена.";
        } else {
            $_SESSION["errors"] = $task->errors;
            $_SESSION["old"] = $_POST;
        }

        header("Location: index.php");
        exit;
    }

    public function show(): void {
        $id = (int)($_GET["id"] ?? 0);

        $currentTask = Task::find($this->db, $id);

        if (!$currentTask) {
            die("Задача не найдена.");
        }

        $task = new Task($currentTask);

        $successMessage = $_SESSION["success"] ?? "";
        unset($_SESSION["success"]);

        $errors = [];
        require "views/task.php";
    }

    public function update(): void {
        $id = (int)($_GET["id"] ?? 0);
        
        $currentTask = Task::find($this->db, $id);

        if (!$currentTask) {
            die("Задача не найдена.");
        }

        $task = new Task($_POST);

        if ($task->validate()) {
            $task->update($this->db, $id);

            $_SESSION["success"] = "Задача успешно обновлена.";

            header("Location: index.php?action=show&id=" . $id);
            exit;
        }

        $errors = $task->errors;
        $successMessage = "";

        require "views/task.php";
    }
}