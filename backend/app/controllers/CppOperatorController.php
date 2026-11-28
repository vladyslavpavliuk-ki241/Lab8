<?php
require_once('./app/repositories/CppOperatorRepository.php');
require_once('./app/repositories/CategoryRepository.php');
require_once('./app/repositories/ParameterRepository.php');
require_once('./app/repositories/OperatorParameterRepository.php');

class CppOperatorController {
    private $pdo;
    private $operatorRepo;
    private $catRepo;
    private $paramRepo;
    private $opParamRepo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->operatorRepo = new CppOperatorRepository($this->pdo);
        $this->catRepo = new CategoryRepository($this->pdo);
        $this->paramRepo = new ParameterRepository($this->pdo);
        $this->opParamRepo = new OperatorParameterRepository($this->pdo);

        $this->operatorRepo->getAllFromDatabase();
        $this->catRepo->getAllFromDatabase();
        $this->paramRepo->getAllFromDatabase();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (isset($_GET['id'])) {
                $result = $this->operatorRepo->getDataAsJSONById($_GET['id'], $this->catRepo, $this->opParamRepo);
                if ($result == "null") {
                    http_response_code(404);
                    echo '{"error":"Not found"}';
                } else {
                    echo $result;
                }
            } else if (isset($_GET['search']) && $_GET['search'] != "") {
                echo $this->operatorRepo->getDataAsJSONBySearchTerm($_GET['search'], $this->catRepo, $this->opParamRepo);
            } else {
                echo $this->operatorRepo->getDataAsJSON($this->catRepo, $this->opParamRepo);
            }

        } else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);
            $parameters = $this->paramRepo->getDataAsArray();
            $lastId = $this->operatorRepo->insertIntoDatabase($data);

            foreach ($parameters as $parameter) {
                if (isset($data['parameter_' . $parameter['id']]) && $data['parameter_' . $parameter['id']] !== '') {
                    $this->opParamRepo->insertIntoDatabase([
                        'parameterId' => $parameter['id'],
                        'operatorId' => $lastId,
                        'value' => $data['parameter_' . $parameter['id']]
                    ]);
                }
            }
            http_response_code(201);
            echo '{"status":"success","id":' . $lastId . '}';

        } else if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
            if (isset($_REQUEST['id'])) {
                $this->operatorRepo->deleteFromDatabase($_REQUEST['id']);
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
                $parameters = $this->paramRepo->getDataAsArray();
                $this->operatorRepo->updateInDatabaseById($data);

                foreach ($parameters as $parameter) {
                    if (isset($data['parameter_' . $parameter['id']])) {
                        $this->opParamRepo->updateInDatabaseByOperatorIdAndParameterId([
                            'operatorId' => $data['id'],
                            'parameterId' => $parameter['id'],
                            'value' => $data['parameter_' . $parameter['id']]
                        ]);
                    }
                }
                if (!empty($data['photo'])) {
                    $this->operatorRepo->updateInDatabasePhotoById($_REQUEST['id'], $data['photo']);
                }
                http_response_code(202);
                echo '{"status":"success","id":' . $_REQUEST['id'] . '}';
            } else {
                http_response_code(400);
                echo '{"error":"ID parameter is missing"}';
            }
        }
    }
}