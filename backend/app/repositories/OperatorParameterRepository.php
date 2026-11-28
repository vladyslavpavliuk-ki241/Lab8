<?php
require_once('./app/models/OperatorParameter.php');
require_once('./app/repositories/BaseRepository.php');

class OperatorParameterRepository extends BaseRepository {
    public function add($dataArray) {
        $param = new OperatorParameter($dataArray);
        array_push($this->list, $param);
    }

    public function flush() {
        $this->list = [];
    }

    public function displayAll() {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData();
        }
    }

    public function getAllOperatorParametersFromDatabaseById($operatorId) {
        $stmt = $this->pdo->prepare("SELECT `operatorParameters`.*, `parameters`.`name` AS `parameterName`, `parameters`.`units`
                                     FROM operatorParameters
                                     INNER JOIN parameters ON operatorParameters.parameterId = parameters.id
                                     WHERE operatorParameters.operatorId = :operatorId");
        $stmt->execute([':operatorId' => $operatorId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $this->add($row);
        }
    }

    public function insertIntoDatabase($dataArray) {
        $stmt = $this->pdo->prepare("INSERT INTO operatorParameters (parameterId, operatorId, value) VALUES (:parameterId, :operatorId, :value)");
        $stmt->bindParam(':parameterId', $dataArray['parameterId']);
        $stmt->bindParam(':operatorId', $dataArray['operatorId']);
        $stmt->bindParam(':value', $dataArray['value']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function deleteFromDatabase($id) {
        $stmt = $this->pdo->prepare("DELETE FROM operatorParameters WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function updateInDatabaseById($dataArray) {
        $stmt = $this->pdo->prepare("UPDATE operatorParameters SET value = :value WHERE id = :id");
        $stmt->bindParam(':value', $dataArray['value']);
        $stmt->bindParam(':id', $dataArray['id']);
        $stmt->execute();
    }

    public function updateInDatabaseByOperatorIdAndParameterId($dataArray) {
        $stmt = $this->pdo->prepare("DELETE FROM operatorParameters WHERE operatorId = :operatorId AND parameterId = :parameterId");
        $stmt->bindParam(':operatorId', $dataArray['operatorId']);
        $stmt->bindParam(':parameterId', $dataArray['parameterId']);
        $stmt->execute();

        if ($dataArray['value'] !== '') {
            $stmt = $this->pdo->prepare("INSERT INTO operatorParameters (parameterId, operatorId, value) VALUES (:parameterId, :operatorId, :value)");
            $stmt->bindParam(':parameterId', $dataArray['parameterId']);
            $stmt->bindParam(':operatorId', $dataArray['operatorId']);
            $stmt->bindParam(':value', $dataArray['value']);
            $stmt->execute();
        }
    }

    public function getDataAsArray() {
        $dataArray = [];
        for ($i = 0; $i < count($this->list); $i++) {
            array_push($dataArray, $this->list[$i]->getAsArray());
        }
        return $dataArray;
    }

    public function getDataAsJSONById($id) {
        return json_encode($this->findById($id), JSON_UNESCAPED_UNICODE);
    }
}