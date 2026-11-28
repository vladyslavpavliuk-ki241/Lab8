<?php
require_once('./app/repositories/ParameterRepository.php');

class ParameterController {
    private $pdo;
    private $paramRepo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->paramRepo = new ParameterRepository($this->pdo);
        $this->paramRepo->getAllFromDatabase();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (isset($_GET['id'])) {
                $result = $this->paramRepo->getDataAsJSONById($_GET['id']);
                if ($result == "null") {
                    http_response_code(404);
                    echo '{"error":"Not found"}';
                } else {
                    echo $result;
                }
            } else {
                echo $this->paramRepo->getDataAsJSON();
            }
        } else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            $lastId = $this->paramRepo->insertIntoDatabase([
                'name' => trim($data['name'] ?? ''),
                'units' => trim($data['units'] ?? '')
            ]);
            http_response_code(201);
            echo '{"status":"success","id":' . $lastId . '}';
        } else if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
            if (isset($_REQUEST['id'])) {
                $raw = file_get_contents('php://input');
                $data = json_decode($raw, true);
                $data['id'] = $_REQUEST['id'];
                $this->paramRepo->updateInDatabaseById($data);
                http_response_code(202);
                echo '{"status":"success","id":' . $_REQUEST['id'] . '}';
            } else {
                http_response_code(400);
                echo '{"error":"ID parameter is missing"}';
            }
        } else if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
            if (isset($_REQUEST['id'])) {
                $this->paramRepo->deleteFromDatabase($_REQUEST['id']);
                http_response_code(202);
                echo '{"status":"success","id":' . $_REQUEST['id'] . '}';
            } else {
                http_response_code(400);
                echo '{"error":"ID parameter is missing"}';
            }
        }
    }
}