<?php
require_once('./app/repositories/CategoryRepository.php');

class CategoryController {
    private $pdo;
    private $catRepo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->catRepo = new CategoryRepository($this->pdo);
        $this->catRepo->getAllFromDatabase();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (isset($_GET['id'])) {
                $result = $this->catRepo->getDataAsJSONById($_GET['id']);
                if ($result == "null") {
                    http_response_code(404);
                    echo '{"error":"Not found"}';
                } else {
                    echo $result;
                }
            } else {
                echo $this->catRepo->getDataAsJSON();
            }
        } else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            $lastId = $this->catRepo->insertIntoDatabase(['name' => trim($data['name'] ?? '')]);
            http_response_code(201);
            echo '{"status":"success","id":' . $lastId . '}';
        } else if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
            if (isset($_REQUEST['id'])) {
                $this->catRepo->deleteFromDatabase($_REQUEST['id']);
                http_response_code(202);
                echo '{"status":"success","id":' . $_REQUEST['id'] . '}';
            } else {
                http_response_code(400);
                echo '{"error":"ID parameter is missing"}';
            }
        } else if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
            if (isset($_REQUEST['id'])) {
                $raw = file_get_contents('php://input');
                $data = json_decode($raw, true);
                $data['id'] = $_REQUEST['id'];
                $this->catRepo->updateInDatabaseById($data);
                http_response_code(202);
                echo '{"status":"success","id":' . $_REQUEST['id'] . '}';
            } else {
                http_response_code(400);
                echo '{"error":"ID parameter is missing"}';
            }
        }
    }
}