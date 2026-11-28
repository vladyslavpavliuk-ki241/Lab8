<?php
require_once('./app/models/BaseEntity.php');

class CppOperator extends BaseEntity {
    private $name;
    private $description;
    private $cppVersion;
    private $categoryId;
    private $photo;

    public function __construct($dataArray) {
        $this->id = intval($dataArray['id']);
        $this->name = $dataArray['name'];
        $this->description = $dataArray['description'];
        $this->cppVersion = $dataArray['cppVersion'];
        $this->categoryId = $dataArray['categoryId'];
        $this->photo = $dataArray['photo'] ?? '';
    }

    public function getAsArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'cppVersion' => $this->cppVersion,
            'categoryId' => $this->categoryId,
            'photo' => $this->photo
        ];
    }

    public function displayData($categoryRepository) {
        $categoryData = $categoryRepository->findById($this->categoryId);
        echo "{$this->id}. {$this->name} — {$this->description}. <i>Стандарт: C++{$this->cppVersion}</i>, Категорія {$categoryData['name']}</br>";
    }

    public function updateData($dataArray) {
        $this->name = $dataArray['name'];
        $this->description = $dataArray['description'];
        $this->cppVersion = $dataArray['cppVersion'];
        $this->categoryId = $dataArray['categoryId'];
        $this->photo = $dataArray['photo'] ?? $this->photo;
    }
}