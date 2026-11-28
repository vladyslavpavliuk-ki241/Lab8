<?php
require_once('./app/models/CppOperator.php');
require_once('./app/repositories/BaseRepository.php');

class CppOperatorRepository extends BaseRepository {
    public function add($dataArray) {
        $op = new CppOperator($dataArray);
        array_push($this->list, $op);
    }

    public function displayAll($categoryRepository) {
        for ($i = 0; $i < count($this->list); $i++) {
            $this->list[$i]->displayData($categoryRepository);
        }
    }

    public function getAllFromDatabase() {
        $stmt = $this->pdo->query("SELECT * FROM operators ORDER BY id");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $this->add($row);
        }
    }

    public function insertIntoDatabase($dataArray) {
        $stmt = $this->pdo->prepare("INSERT INTO operators (name, description, cppVersion, categoryId, photo) VALUES (:name, :description, :cppVersion, :categoryId, :photo)");
        $photo = $dataArray['photo'] ?? '';
        $stmt->bindParam(':name', $dataArray['name']);
        $stmt->bindParam(':description', $dataArray['description']);
        $stmt->bindParam(':cppVersion', $dataArray['cppVersion']);
        $stmt->bindParam(':categoryId', $dataArray['categoryId']);
        $stmt->bindParam(':photo', $photo);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function deleteFromDatabase($id) {
        $stmt = $this->pdo->prepare("DELETE FROM operators WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function updateInDatabaseById($dataArray) {
        $stmt = $this->pdo->prepare("UPDATE operators SET name = :name, description = :description, cppVersion = :cppVersion, categoryId = :categoryId WHERE id = :id");
        $stmt->bindParam(':name', $dataArray['name']);
        $stmt->bindParam(':description', $dataArray['description']);
        $stmt->bindParam(':cppVersion', $dataArray['cppVersion']);
        $stmt->bindParam(':categoryId', $dataArray['categoryId']);
        $stmt->bindParam(':id', $dataArray['id']);
        $stmt->execute();
    }

    public function updateInDatabasePhotoById($id, $photo) {
        $stmt = $this->pdo->prepare("UPDATE operators SET photo = :photo WHERE id = :id");
        $stmt->bindParam(':photo', $photo);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function getDataAsJSON($categoryRepository, $operatorParameterRepository) {
        $dataArray = [];
        for ($i = 0; $i < count($this->list); $i++) {
            $opData = $this->list[$i]->getAsArray();
            $categoryData = $categoryRepository->findById($opData['categoryId']);
            $opData['category'] = $categoryData ? $categoryData['name'] : 'Невідомо';
            $operatorParameterRepository->getAllOperatorParametersFromDatabaseById($opData['id']);
            $opData['parameters'] = $operatorParameterRepository->getDataAsArray();
            $operatorParameterRepository->flush();
            array_push($dataArray, $opData);
        }
        return json_encode($dataArray, JSON_UNESCAPED_UNICODE);
    }

    public function getDataAsJSONById($id, $categoryRepository, $operatorParameterRepository) {
        $opData = $this->findById($id);
        if (!$opData) {
            return "null";
        }
        $categoryData = $categoryRepository->findById($opData['categoryId']);
        $opData['category'] = $categoryData ? $categoryData['name'] : 'Невідомо';
        $operatorParameterRepository->getAllOperatorParametersFromDatabaseById($id);
        $opData['parameters'] = $operatorParameterRepository->getDataAsArray();
        $operatorParameterRepository->flush();
        return json_encode($opData, JSON_UNESCAPED_UNICODE);
    }

    public function getDataAsJSONBySearchTerm($searchTerm, $categoryRepository, $operatorParameterRepository) {
        $dataArray = [];
        $searchTerm = "%" . $searchTerm . "%";
        $stmt = $this->pdo->prepare("SELECT * FROM `operators` WHERE name LIKE :searchTerm OR description LIKE :searchTerm ORDER BY id");
        $stmt->bindParam(':searchTerm', $searchTerm);
        $stmt->execute();
        $dbData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        for ($i = 0; $i < count($dbData); $i++) {
            $opData = $dbData[$i];
            $categoryData = $categoryRepository->findById($opData['categoryId']);
            $opData['category'] = $categoryData ? $categoryData['name'] : 'Невідомо';
            $operatorParameterRepository->getAllOperatorParametersFromDatabaseById($opData['id']);
            $opData['parameters'] = $operatorParameterRepository->getDataAsArray();
            $operatorParameterRepository->flush();
            array_push($dataArray, $opData);
        }
        return json_encode($dataArray, JSON_UNESCAPED_UNICODE);
    }
}