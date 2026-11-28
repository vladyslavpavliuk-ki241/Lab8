<?php
abstract class BaseRepository {
    protected $list;
    protected $lastid;
    protected $pdo;

    public function __construct($pdo) {
        $this->list = [];
        $this->pdo = $pdo;
    }

    public function getLastId() {
        return $this->lastid;
    }

    public abstract function add($dataArray);

    public function findById($id) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $id) {
                return $this->list[$i]->getAsArray();
            }
        }
        return null;
    }

    public function updateById($dataArray) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $dataArray['id']) {
                $this->list[$i]->updateData($dataArray);
                break;
            }
        }
    }

    public function deleteById($id) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $id) {
                array_splice($this->list, $i, 1);
                break;
            }
        }
    }
}