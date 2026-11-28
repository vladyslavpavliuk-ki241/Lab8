<?php
require_once('./app/models/Category.php');
require_once('./app/repositories/BaseRepository.php');

class CategoryRepository extends BaseRepository {
    public function add($dataArray) {
        $cat = new Category($dataArray);
        array_push($this->list, $cat);
    }

    public function displayAll() {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData();
        }
    }

    public function getAllFromDatabase() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY id");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $this->add($row);
        }
    }

    public function insertIntoDatabase($dataArray) {
        $stmt = $this->pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
        $stmt->bindParam(':name', $dataArray['name']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function deleteFromDatabase($id) {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function updateInDatabaseById($dataArray) {
        $stmt = $this->pdo->prepare("UPDATE categories SET name = :name WHERE id = :id");
        $stmt->bindParam(':name', $dataArray['name']);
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

    public function getDataAsJSONById($id) {
        return json_encode($this->findById($id), JSON_UNESCAPED_UNICODE);
    }
}