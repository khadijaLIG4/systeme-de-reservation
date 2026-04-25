<?php

require_once __DIR__ . '/../config/database.php';

abstract class Model {
    protected $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
}
