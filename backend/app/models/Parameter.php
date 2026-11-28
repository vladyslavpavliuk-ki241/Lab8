<?php
require_once('./app/models/BaseEntity.php');
class Parameter extends BaseEntity{
        private $name;
        private $units;
        public function __construct($dataArray){
            $this->id=intval($dataArray['id']);
            $this->name=$dataArray['name'];
            $this->units=$dataArray['units'];
        }
        public function getAsArray(){
            return ['id'=>$this->id,
            'name'=>$this->name,
            'units'=>$this->units];
        }
        public function displayData(){
            echo "{$this->id}. {$this->name} ({$this->units})</br>";
        }
        public function updateData($dataArray){
            $this->name=$dataArray['name'];
            $this->units=$dataArray['units'];
        }
    }
?>