<?php
require_once('./app/models/Parameter.php');
require_once('./app/repositories/BaseRepository.php');

class ParameterRepository extends BaseRepository {
    public function add($dataArray) {
        $param = new Parameter($dataArray);
        array_push($this->list, $param);
    }

    public function displayAll() {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData();
        }
    }

    public function getAllFromDatabase() {
        $stmt = $this->pdo->query("SELECT * FROM parameters ORDER BY id");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $this->add($row);
        }
    }

    public function insertIntoDatabase($dataArray) {
        $stmt = $this->pdo->prepare("INSERT INTO parameters (name, units) VALUES (:name, :units)");
        $stmt->bindParam(':name', $dataArray['name']);
        $stmt->bindParam(':units', $dataArray['units']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function deleteFromDatabase($id) {
        $stmt = $this->pdo->prepare("DELETE FROM parameters WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function updateInDatabaseById($dataArray) {
        $stmt = $this->pdo->prepare("UPDATE parameters SET name = :name, units = :units WHERE id = :id");
        $stmt->bindParam(':name', $dataArray['name']);
        $stmt->bindParam(':units', $dataArray['units']);
        $stmt->bindParam(':id', $dataArray['id']);
        $stmt->execute();
    }

    public function getDataAsJSON() {
        $dataArray = [];
        for ($i = 0; $i < count($this->list); $i++) {
            array_push($dataArray, $this->list[$i]->getAsArray());
        }
        return json_encode($dataArray, JSON_UNESCAPED_UNICODE);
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