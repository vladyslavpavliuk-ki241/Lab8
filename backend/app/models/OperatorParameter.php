<?php
require_once('./app/models/BaseEntity.php');

class OperatorParameter extends BaseEntity {
    private $parameterId;
    private $operatorId;
    private $value;
    private $parameterName;
    private $units;

    public function __construct($dataArray) {
        $this->id = intval($dataArray['id']);
        $this->parameterId = intval($dataArray['parameterId']);
        $this->operatorId = intval($dataArray['operatorId']);
        $this->parameterName = $dataArray['parameterName'];
        $this->value = $dataArray['value'];
        $this->units = $dataArray['units'];
    }

    public function getAsArray() {
        return [
            'id' => $this->id,
            'parameterId' => $this->parameterId,
            'operatorId' => $this->operatorId,
            'value' => $this->value,
            'parameterName' => $this->parameterName,
            'units' => $this->units
        ];
    }

    public function displayData() {
        echo "{$this->parameterName}: {$this->value} ({$this->units})</br>";
    }

    public function updateData($dataArray) {
        $this->value = $dataArray['value'];
    }
}