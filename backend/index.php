<?php
session_start();
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

require_once('./app/controllers/FileUploadController.php');
require_once('./app/helpers/DBConnect.php');
require_once('./app/controllers/CategoryController.php');
require_once('./app/controllers/ParameterController.php');
require_once('./app/controllers/CppOperatorController.php');
require_once('./app/helpers/LoginHelper.php');
require_once('./config.php');

$loginController = new LoginHelper();

if (isset($_REQUEST['resource'])) {
    $pdo = DBConnect::getConnection(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($_REQUEST['resource'] == 'categories') {
        if (!$loginController->isLoggedIn()) {
            http_response_code(401);
            echo '{"error":"Unauthorized"}';
            exit();
        }
        $catController = new CategoryController($pdo);
        $catController->handleRequest();

    } else if ($_REQUEST['resource'] == 'parameters') {
        if (!$loginController->isLoggedIn()) {
            http_response_code(401);
            echo '{"error":"Unauthorized"}';
            exit();
        }
        $paramController = new ParameterController($pdo);
        $paramController->handleRequest();

    } else if ($_REQUEST['resource'] == 'operators') {
        if (!$loginController->isLoggedIn()) {
            http_response_code(401);
            echo '{"error":"Unauthorized"}';
            exit();
        }
        $operatorController = new CppOperatorController($pdo);
        $operatorController->handleRequest();

    } else if ($_REQUEST['resource'] == 'opfiles') {
        if (!$loginController->isLoggedIn()) {
            http_response_code(401);
            echo '{"error":"Unauthorized"}';
            exit();
        }
        $fileUploadController = new FileUploadController();
        $fileUploadController->handleRequest();

    } else if ($_REQUEST['resource'] == 'login') {
        $action = $_REQUEST['action'] ?? '';
        if ($action == "checklogin") {
            if ($loginController->isLoggedIn()) {
                http_response_code(200);
                echo '{"loggedIn":true}';
            } else {
                http_response_code(401);
                echo '{"loggedIn":false}';
            }
        } else if ($action == "login") {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            if ($loginController->login($data['username'] ?? '', $data['password'] ?? '', $pdo)) {
                http_response_code(200);
                echo '{"loggedIn":true}';
            } else {
                http_response_code(401);
                echo '{"loggedIn":false}';
            }
        } else if ($action == "logout") {
            $loginController->logout();
            http_response_code(200);
            echo '{"loggedIn":false}';
        } else {
            http_response_code(400);
            echo '{"error":"Invalid action"}';
        }

    } else {
        http_response_code(400);
        echo '{"error":"Invalid resource"}';
    }
} else {
    http_response_code(400);
    echo '{"error":"Entity is required"}';
}