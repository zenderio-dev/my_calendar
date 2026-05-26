<?php
session_start();

require_once "db.php";
require_once "models/Task.php";
require_once "controllers/TaskController.php";

$controller = new TaskController($db);

$action = $_GET["action"] ?? "index";

if ($action === "store" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $controller->store();
} elseif ($action === "show") {
    $controller->show();
} elseif ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $controller->update();
} else {
    $controller->index();
}