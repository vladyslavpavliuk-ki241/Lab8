<?php
require_once('./app/models/BaseEntity.php');

class Category extends BaseEntity {
    private $name;

    public function __construct($dataArray) {
        $this->id = intval($dataArray['id']);
        $this->name = $dataArray['name'];
    }

    public function getAsArray() {
        return [
            'id' => $this->id,
            'name' => $this->name
        ];
    }

    public function displayData() {
        echo "{$this->id}. {$this->name}</br>";
    }

    public function updateData($dataArray) {
        $this->name = $dataArray['name'];
    }
}